<?php

namespace App\Services\Sri;

use App\Models\ComprobanteElectronico;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Paso 2: firma el XML generado con el .p12 de la sucursal y lo verifica antes de guardarlo.
 * No envia nada al SRI.
 */
class FirmadorComprobante
{
    public function __construct(
        private XadesBesSigner $signer,
        private SriXsdValidator $validator,
        private string $version,
    ) {
    }

    public static function make(): self
    {
        return new self(new XadesBesSigner(), new SriXsdValidator(), config('sri.version_factura'));
    }

    public function firmar(ComprobanteElectronico $c): ComprobanteElectronico
    {
        if ($c->xml_firmado) {
            return $c; // idempotente
        }
        if ($c->estado !== ComprobanteElectronico::ESTADO_GENERADO || !$c->xml_generado) {
            throw new RuntimeException('Solo se puede firmar un comprobante en estado generado');
        }

        $s = $c->sucursal;
        if (!$s || !$s->firma_p12_path || !$s->firma_p12_clave) {
            throw new RuntimeException('La sucursal no tiene firma electronica configurada');
        }
        if (!Storage::disk('local')->exists($s->firma_p12_path)) {
            throw new RuntimeException("No se encontro el archivo de firma en storage/app/{$s->firma_p12_path}");
        }

        $firmado = $this->signer->firmar(
            $c->xml_generado,
            Storage::disk('local')->get($s->firma_p12_path),
            $s->firma_p12_clave
        );

        // Controles antes de guardar: la firma verifica y el XML sigue cumpliendo el XSD
        $errores = $this->signer->verificar($firmado);
        if ($errores) {
            throw new RuntimeException("La firma generada no verifica:\n" . implode("\n", $errores));
        }

        $xsd = resource_path('sri/factura_V' . str_replace('.', '_', $this->version) . '.xsd');
        $errores = $this->validator->validar($firmado, $xsd);
        if ($errores) {
            throw new RuntimeException("El XML firmado no cumple el XSD:\n" . implode("\n", $errores));
        }

        $c->update([
            'xml_firmado' => $firmado,
            'estado'      => ComprobanteElectronico::ESTADO_FIRMADO,
        ]);

        return $c;
    }
}