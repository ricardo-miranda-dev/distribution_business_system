<?php

namespace App\Console\Commands\FactElectSri;

use App\Models\ComprobanteElectronico as C;
use App\Services\Sri\EnviadorComprobante;
use Illuminate\Console\Command;
use Throwable;

class SriConsultarPendientes extends Command
{
    protected $signature = 'sri:consultar-pendientes {--dias=7 : Antiguedad maxima}';
    protected $description = 'Consulta al SRI la autorizacion de comprobantes en estado recibido o pendiente';

    public function handle(): int
    {
        $desde = now()->subDays((int) $this->option('dias'));
        $envio = EnviadorComprobante::make();
        $total = 0;
        $autorizados = 0;

        C::whereIn('estado', [C::ESTADO_RECIBIDO, C::ESTADO_PENDIENTE])
            ->where('created_at', '>=', $desde)
            ->orderBy('id')
            ->chunkById(50, function ($comprobantes) use ($envio, &$total, &$autorizados) {
                foreach ($comprobantes as $c) {
                    $total++;
                    try {
                        $envio->consultar($c);
                        $c = $c->fresh();
                        if ($c->estaAutorizado()) {
                            $autorizados++;
                            $c->venta?->forceFill(['estado_api' => 'OK'])->save();
                        } elseif ($c->estado === C::ESTADO_RECHAZADO) {
                            $c->venta?->forceFill(['estado_api' => 'ERROR'])->save();
                        }
                    } catch (Throwable $e) {
                        $this->warn("Comprobante {$c->id}: {$e->getMessage()}");
                    }
                }
            });

        $this->info("Consultados: {$total}. Autorizados: {$autorizados}.");
        return self::SUCCESS;
    }
}