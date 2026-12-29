<?php

namespace App\Console\Commands;

use App\Models\ComprobanteElectronico;
use App\Models\Venta;
use App\Services\Sri\FirmadorComprobante;
use Illuminate\Console\Command;

class SriFirmarXml extends Command
{
    protected $signature = 'sri:firmar-xml {venta : ID de la venta} {--mostrar : Imprime el XML firmado}';

    protected $description = 'Firma (XAdES-BES) el XML ya generado de una venta (no envia al SRI)';

    public function handle(): int
    {
        $venta = Venta::with('sucursal')->find($this->argument('venta'));
        if (!$venta) {
            $this->error('La venta no existe.');
            return self::FAILURE;
        }

        $c = ComprobanteElectronico::where('venta_id', $venta->id)
            ->where('tipo', '01')
            ->where('ambiente', (int) $venta->sucursal->ambiente_sri)
            ->first();
        if (!$c) {
            $this->error('La venta no tiene XML generado. Ejecuta primero sri:generar-xml.');
            return self::FAILURE;
        }

        try {
            $c = FirmadorComprobante::make()->firmar($c);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info('XML firmado, verificado y valido contra el XSD.');
        $this->line('Factura:         ' . $c->numeroFactura());
        $this->line('Clave de acceso: ' . $c->clave_acceso);
        $this->line('Estado:          ' . $c->estado);

        if ($this->option('mostrar')) {
            $this->newLine();
            $this->line($c->xml_firmado);
        }

        return self::SUCCESS;
    }
}