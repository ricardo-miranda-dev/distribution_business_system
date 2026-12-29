<?php

namespace App\Console\Commands;

use App\Models\Venta;
use App\Services\Sri\GeneradorComprobante;
use Illuminate\Console\Command;

class SriGenerarXml extends Command
{
    protected $signature = 'sri:generar-xml {venta : ID de la venta} {--mostrar : Imprime el XML generado}';

    protected $description = 'Genera y valida el XML de factura SRI de una venta (no firma ni envia)';

    public function handle(): int
    {
        $venta = Venta::find($this->argument('venta'));
        if (!$venta) {
            $this->error('La venta no existe.');
            return self::FAILURE;
        }

        try {
            $c = GeneradorComprobante::make()->generar($venta);
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $g = $c->mensajes['generacion'] ?? [];

        $this->info('XML generado y valido contra el XSD.');
        $this->line('Factura:        ' . $c->numeroFactura());
        $this->line('Clave de acceso: ' . $c->clave_acceso);
        $this->line('Ambiente:        ' . ($c->ambiente === 1 ? 'pruebas' : 'produccion'));
        $this->line('Importe XML:     ' . ($g['importe_total'] ?? '?') . '   Total ERP: ' . ($g['total_erp'] ?? '?'));
        $this->line('Diferencia ERP:  ' . ($g['diferencia_erp'] ?? '?'));

        if ($this->option('mostrar')) {
            $this->newLine();
            $this->line($c->xml_generado);
        }

        return self::SUCCESS;
    }
}