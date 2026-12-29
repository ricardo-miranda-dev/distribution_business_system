<?php

namespace App\Services;

use App\Support\CalculoIva;
use Illuminate\Support\Facades\Log;

class FacturacionService
{
    public function emitirFactura($venta)
    {
        $url = "https://azur.com.ec/plataforma/api/v2/factura/emision";

        $payload = $this->buildPayload($venta);

        if (!$venta->sucursal || !$venta->sucursal->azur_api_key) {
            throw new \Exception('Sucursal sin API KEY configurada');
        }
        $response = $this->sendCurl($url, $payload);

        return $response;
    }

    public function eliminarComprobante($venta)
    {
        $url = "https://azur.com.ec/plataforma/api/v2/eliminar/comprobante";

        $payload = $this->buildPayloadEliminar($venta);

        if (!$venta->sucursal || !$venta->sucursal->azur_api_key) {
            throw new \Exception('Sucursal sin API KEY configurada');
        }
        $response = $this->sendCurl($url, $payload);

        return $response;
    }

    private function sendCurl($url, $data)
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $result = curl_exec($ch);
        /* dd([
            'raw_response' => $result,
            'http_code' => curl_getinfo($ch, CURLINFO_HTTP_CODE),
            'error' => curl_error($ch)
        ]); */

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception("Error CURL: " . $error);
        }

        curl_close($ch);

        return json_decode($result, true);
    }

    private function buildPayload($venta)
    {
        
        if (!$venta->cliente || !$venta->cliente->persona) {
            throw new \Exception('Cliente incompleto para facturación');
        }
        return [
            "api_key" => $venta->sucursal->azur_api_key,
            "codigoDoc" => "01",

            "emisor" => [
                "manejo_interno_secuencia" => "NO",
                "secuencial" => str_pad($venta->numero_comprobante, 9, '0', STR_PAD_LEFT),
                "fecha_emision" => $venta->fecha_hora->format('Y/m/d')
            ],

            "comprador" => [
                "tipo_identificacion" => $this->getTipoIdentificacion($venta->cliente),
                "identificacion" => $venta->cliente->persona->numero_documento,
                "razon_social" => $venta->cliente->persona->razon_social,
                "direccion" => $venta->cliente->persona->direccion ?? "N/A",
                "telefono" => $venta->cliente->persona->telefono ?? "",
                "correo" => $venta->cliente->persona->correo ?? ""
            ],

            "items" => $venta->productos->map(function ($p) {
                return [
                    "codigo_principal" => $p->codigo,
                    "descripcion" => $p->nombre,
                    "tipoproducto" => 1,
                    "tipo_iva" => 2,
                    "precio_unitario" => CalculoIva::precioSinIvaVisual((float) $p->pivot->precio_venta),
                    "cantidad" => round((float)$p->pivot->cantidad, 5),
                    "descuento" => round((float)$p->pivot->descuento ?? 0, 2),
                ];
            })->toArray(),

            "pagos" => [
                [
                    "tipo" => "20",
                    "total" => $venta->total
                ]
            ]
        ];
    }

    private function buildPayloadEliminar($venta)
    {
        if (!$venta->cliente || !$venta->cliente->persona) {
            throw new \Exception('Cliente incompleto para facturación');
        }
        return [
            "api_key" => $venta->sucursal->azur_api_key,
            "claveacceso" => $venta->clave_acceso
        ];
    }

    private function getTipoIdentificacion($cliente)
    {
        $doc = $cliente->persona->documento->tipo_documento;
        
        return match ($doc) {
            'RUC' => '04',
            'CI' => '05',
            'Pasaporte' => '06',
            default => '07' // consumidor final
        };
    }
}