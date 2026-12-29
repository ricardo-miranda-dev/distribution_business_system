<?php

namespace App\Console\Commands\FactElectSri;

use App\Services\FactElectSri\FacturacionElectronicaService;
use Illuminate\Console\Command;

class SriFacturar extends Command
{
    protected $signature = 'sri:facturar {venta : ID de la venta}';

    protected $description = 'Ejecuta generar + firmar + enviar y encola la espera de autorizacion';

    public function handle(): int
    {
        $r = FacturacionElectronicaService::make()->emitir((int) $this->argument('venta'));

        if ($r->comprobante) {
            $this->line('Factura:         ' . $r->comprobante->numeroFactura());
            $this->line('Clave de acceso: ' . $r->comprobante->clave_acceso);
        }
        $this->line('Estado:          ' . $r->estado . ' (' . $r->descripcion() . ')');
        $this->line('Pasos:           ' . json_encode($r->pasos));

        foreach ($r->mensajes as $m) {
            $this->line("  [{$m['tipo']}] {$m['identificador']} {$m['mensaje']}");
        }

        if ($r->error) $this->error($r->error);

        return $r->ok ? self::SUCCESS : self::FAILURE;
    }
}