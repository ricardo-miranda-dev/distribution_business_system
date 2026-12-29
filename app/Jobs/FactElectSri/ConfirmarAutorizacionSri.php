<?php

namespace App\Jobs\FactElectSri;

use App\Models\ComprobanteElectronico as C;
use App\Services\Sri\EnviadorComprobante;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\FacturaAutorizadaMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Throwable;

class ConfirmarAutorizacionSri implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Reintentos antes de dejarlo pendiente para el cron de barrido. */
    public int $tries = 6;

    /** Timeout por intento (cada consulta al SRI es rapida). */
    public int $timeout = 30;

    /** No reintentar si la excepcion es de negocio. */
    public bool $failOnTimeout = false;

    public function __construct(public int $comprobanteId) {}

    /** Backoff progresivo: 30s, 60s, 120s, 240s, 480s entre intentos. */
    public function backoff(): array
    {
        return [30, 60, 120, 240, 480];
    }

    private function generarRide(C $c): void
    {
        $rel = 'rides/ride_' . $c->clave_acceso . '.pdf';
        if (Storage::disk('local')->exists($rel)) {
            return; // idempotente
        }

        try {
            $pdf = Pdf::loadView('rides.factura', [
                'venta' => $c->venta,
            ])->setPaper('a4', 'portrait');

            Storage::disk('local')->put($rel, $pdf->output());
        } catch (\Throwable $e) {
            Log::error('Error generando RIDE', [
                'comprobante_id' => $c->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function handle(): void
    {
        $c = C::with('venta.cliente.Persona','venta.sucursal')->find($this->comprobanteId);
        if (!$c) return;

        if ($c->estaAutorizado() || $c->estado === C::ESTADO_RECHAZADO) {
            $this->marcarVenta($c);
            return;
        }
        if (!in_array($c->estado, [C::ESTADO_RECIBIDO, C::ESTADO_PENDIENTE], true)) {
            return;
        }

        EnviadorComprobante::make()->consultar($c);
        $c = $c->fresh();

        if ($c->estaAutorizado() || $c->estado === C::ESTADO_RECHAZADO) {
            $this->marcarVenta($c);
            $this->generarRide($c);
            $this->enviarCorreoCliente($c);  
            return; // fin, no reintentar
            
        }

        // Sigue pendiente: forzamos un reintento para volver a consultar mas tarde.
        throw new \RuntimeException('El SRI aun no autoriza el comprobante; reintentando.');
    }

    private function enviarCorreoCliente(C $c): void
    {
        // Cadena: Venta -> Cliente -> Persona
        $persona = $c->venta?->cliente?->Persona;
        $email = $persona?->correo;

        if (!$email) {
            Log::warning('Factura autorizada sin correo de cliente', [
                'comprobante_id' => $c->id,
                'venta_id' => $c->venta_id,
            ]);
            return;
        }

        try {
            Mail::to($email)
                ->send(new FacturaAutorizadaMail($c));
        } catch (\Throwable $e) {
            Log::error('Error enviando factura autorizada al cliente', [
                'comprobante_id' => $c->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function failed(Throwable $e): void
    {
        // Se agotaron los reintentos: lo dejamos pendiente y el cron de barrido lo retomara.
        $c = C::find($this->comprobanteId);
        if ($c && !$c->estaAutorizado() && $c->estado !== C::ESTADO_RECHAZADO) {
            $c->forceFill(['estado' => C::ESTADO_PENDIENTE])->save();
        }
    }

    private function marcarVenta(C $c): void
    {
        $venta = $c->venta;
        if (!$venta) return;

        $venta->forceFill([
            'estado_api' => $c->estaAutorizado() ? 'OK' : 'ERROR',
        ])->save();
    }
}