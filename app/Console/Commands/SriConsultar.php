<?php

namespace App\Console\Commands;

use App\Models\ComprobanteElectronico as C;
use App\Models\Venta;
use App\Services\Sri\EnviadorComprobante;
use Illuminate\Console\Command;

class SriConsultar extends Command
{
    protected $signature = 'sri:consultar {venta : ID de la venta}';

    protected $description = 'Consulta en el SRI la autorizacion de un comprobante ya recibido';

    public function handle(): int
    {
        $venta = Venta::with('sucursal')->find($this->argument('venta'));
        $c = $venta ? C::where('venta_id', $venta->id)->where('tipo', '01')
            ->where('ambiente', (int) $venta->sucursal->ambiente_sri)->first() : null;
        if (!$c) {
            $this->error('No hay comprobante para esa venta.');
            return self::FAILURE;
        }

        try {
            if (in_array($c->estado, [C::ESTADO_RECIBIDO, C::ESTADO_PENDIENTE], true)) {
                EnviadorComprobante::make()->consultar($c);
            }
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->line('Factura ' . $c->numeroFactura() . '  estado: ' . $c->estado);
        if ($c->estado === C::ESTADO_AUTORIZADO) {
            $this->info('AUTORIZADO  n.º ' . $c->numero_autorizacion . '  (' . $c->fecha_autorizacion . ')');
        }
        $mensajes = $c->mensajes ?? [];
        $historial = $mensajes['autorizacion'] ?? [];
        $ultimo = $historial ? end($historial) : [];
        foreach ($ultimo['mensajes'] ?? [] as $m) {
            $this->line("  [{$m['tipo']}] {$m['identificador']} {$m['mensaje']}");
        }

        return self::SUCCESS;
    }
}