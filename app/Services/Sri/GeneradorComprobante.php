<?php

namespace App\Services\Sri;

use App\Models\ComprobanteElectronico;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Paso 1: genera y valida el XML de una venta y lo registra en comprobantes_electronicos.
 * No firma ni envia nada al SRI.
 */
class GeneradorComprobante
{
    public function __construct(
        private FacturaDesdeVenta $mapper,
        private FacturaXmlBuilder $builder,
        private SriXsdValidator $validator,
        private string $version,
    ) {
    }

    public static function make(): self
    {
        $cfg = config('sri');

        return new self(
            new FacturaDesdeVenta($cfg, new ClaveAccesoGenerator()),
            new FacturaXmlBuilder($cfg['version_factura'], $cfg['iva'], $cfg['consumidor_final_max']),
            new SriXsdValidator(),
            $cfg['version_factura'],
        );
    }

    public function generar($venta): ComprobanteElectronico
    {
        $venta->loadMissing(['sucursal', 'cliente.persona.documento', 'productos']);

        $ambiente = (int) ($venta->sucursal->ambiente_sri ?? 0);

        // Idempotente: una venta tiene un solo comprobante por ambiente
        $existente = ComprobanteElectronico::where('venta_id', $venta->id)
            ->where('tipo', '01')
            ->where('ambiente', $ambiente)
            ->first();
        if ($existente) {
            return $existente;
        }

        // Una venta ya facturada por AZUR trae su clave de acceso: no la pisamos
        if (!empty($venta->clave_acceso)) {
            throw new RuntimeException(
                'La venta ya tiene clave de acceso (' . $venta->clave_acceso . '); parece emitida por otro proveedor. Usa una venta nueva.'
            );
        }

        $datos = $this->mapper->armar($venta);
        $xml = $this->builder->construir($datos);

        $errores = $this->validator->validar($xml, $this->rutaXsd());
        if ($errores) {
            throw new RuntimeException("El XML no cumple el XSD:\n" . implode("\n", $errores));
        }

        return DB::transaction(function () use ($venta, $datos, $xml, $ambiente) {
            $c = ComprobanteElectronico::create([
                'venta_id'        => $venta->id,
                'sucursal_id'     => $venta->sucursal_id,
                'tipo'            => '01',
                'ambiente'        => $ambiente,
                'establecimiento' => $datos['estab'],
                'punto_emision'   => $datos['ptoEmi'],
                'secuencial'      => $datos['secuencial'],
                'clave_acceso'    => $datos['claveAcceso'],
                'estado'          => ComprobanteElectronico::ESTADO_GENERADO,
                'xml_generado'    => $xml,
                'mensajes'        => ['generacion' => [
                    'diferencia_erp'  => $datos['totales']['diferencia_erp'],
                    'importe_total'   => $datos['totales']['importeTotal'],
                    'total_erp'       => $datos['totales']['total_erp'],
                    'iva_suma_lineas' => $datos['totales']['iva_suma_lineas'],
                    'iva'             => $datos['totales']['iva'],
                ]],
            ]);

            $venta->forceFill(['clave_acceso' => $datos['claveAcceso']])->save();

            return $c;
        });
    }

    private function rutaXsd(): string
    {
        return resource_path('sri/factura_V' . str_replace('.', '_', $this->version) . '.xsd');
    }
}