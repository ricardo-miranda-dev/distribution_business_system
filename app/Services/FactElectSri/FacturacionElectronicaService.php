<?php

namespace App\Services\FactElectSri;

use App\Jobs\FactElectSri\ConfirmarAutorizacionSri;
use App\Models\ComprobanteElectronico as C;
use App\Models\Venta;
use App\Services\Sri\EnviadorComprobante;
use App\Services\Sri\FirmadorComprobante;
use App\Services\Sri\GeneradorComprobante;
use Illuminate\Support\Facades\Log;
use Throwable;

class FacturacionElectronicaService
{
    public function __construct(
        private GeneradorComprobante $generador,
        private FirmadorComprobante $firmador,
        private EnviadorComprobante $enviador,
    ) {}

    public static function make(): self
    {
        return new self(
            GeneradorComprobante::make(),
            FirmadorComprobante::make(),
            EnviadorComprobante::make(),
        );
    }

    /**
     * Ejecuta generar + firmar + enviar (rapido, sin esperar autorizacion).
     * Encola un Job para que la autorizacion se resuelva en background.
     * Este es el metodo que dispara el boton "reintentar".
     */
    public function emitir(int|Venta $venta): ResultadoFacturacion
    {
        $venta = $venta instanceof Venta
            ? $venta->loadMissing('sucursal')
            : Venta::with('sucursal')->find($venta);

        if (!$venta) {
            return new ResultadoFacturacion(ok: false, estado: 'desconocido', error: 'La venta no existe.');
        }
        if (!$venta->sucursal) {
            return $this->fallar($venta, 'La venta no tiene sucursal asociada.');
        }

        $pasos = ['generar' => false, 'firmar' => false, 'enviar' => false, 'encolado' => false];

        try {
            // Si ya esta autorizado, no hacemos nada mas.
            $existente = $this->comprobanteDe($venta);
            if ($existente && $existente->estaAutorizado()) {
                return $this->exito($venta, $existente, $pasos);
            }

            // 1) Generar
            $c = $this->generador->generar($venta);
            $pasos['generar'] = true;
            if ($c->estaAutorizado()) {
                return $this->exito($venta, $c, $pasos);
            }
            if ($c->estado === C::ESTADO_RECHAZADO) {
                return $this->rechazo($venta, $c, $pasos);
            }

            // 2) Firmar
            if (!$c->xml_firmado) {
                $c = $this->firmador->firmar($c);
            }
            $pasos['firmar'] = true;
            if ($c->estaAutorizado()) {
                return $this->exito($venta, $c, $pasos);
            }

            // 3) Enviar
            if (in_array($c->estado, [C::ESTADO_FIRMADO, C::ESTADO_PENDIENTE], true)) {
                $c = $this->enviador->enviar($c);
            }
            $pasos['enviar'] = in_array(
                $c->estado,
                [C::ESTADO_RECIBIDO, C::ESTADO_AUTORIZADO, C::ESTADO_RECHAZADO],
                true,
            );
            if ($c->estaAutorizado()) {
                return $this->exito($venta, $c, $pasos);
            }
            if ($c->estado === C::ESTADO_RECHAZADO) {
                return $this->rechazo($venta, $c, $pasos);
            }

            // 4) Encolar Job de espera de autorizacion
            if (in_array($c->estado, [C::ESTADO_RECIBIDO, C::ESTADO_PENDIENTE], true)) {
                ConfirmarAutorizacionSri::dispatch($c->id);
                $pasos['encolado'] = true;
            }

            return $this->exito($venta, $c, $pasos);

        } catch (Throwable $e) {
            return $this->fallar($venta, $e->getMessage(), $pasos);
        }
    }

    // ------- helpers -------

    private function comprobanteDe(Venta $venta): ?C
    {
        return C::where('venta_id', $venta->id)
            ->where('tipo', '01')
            ->where('ambiente', (int) $venta->sucursal->ambiente_sri)
            ->first();
    }

    private function exito(Venta $venta, C $c, array $pasos): ResultadoFacturacion
    {
        $this->marcarVenta($venta, $c->estaAutorizado() ? 'OK' : 'PROCESANDO');

        return new ResultadoFacturacion(
            ok: true,
            estado: $c->estado,
            comprobante: $c,
            mensajes: $this->mensajes($c),
            pasos: $pasos,
        );
    }

    private function rechazo(Venta $venta, C $c, array $pasos): ResultadoFacturacion
    {
        $this->marcarVenta($venta, 'ERROR');

        return new ResultadoFacturacion(
            ok: false,
            estado: $c->estado,
            comprobante: $c,
            mensajes: $this->mensajes($c),
            error: 'El SRI rechazo el comprobante.',
            pasos: $pasos,
        );
    }

    private function fallar(Venta $venta, string $error, array $pasos = []): ResultadoFacturacion
    {
        Log::error('Facturacion electronica fallo', [
            'venta_id' => $venta->id,
            'error'    => $error,
            'pasos'    => $pasos,
        ]);

        $c = $this->comprobanteDe($venta);
        if (!$c || !$c->estaAutorizado()) {
            $this->marcarVenta($venta, 'ERROR');
        }

        return new ResultadoFacturacion(
            ok: false,
            estado: $c?->estado ?? 'sin_comprobante',
            comprobante: $c,
            mensajes: $c ? $this->mensajes($c) : [],
            error: $error,
            pasos: $pasos,
        );
    }

    private function marcarVenta(Venta $venta, ?string $estadoApi): void
    {
        try {
            $venta->forceFill(['estado_api' => $estadoApi])->save();
        } catch (Throwable $e) {
            Log::warning('No se pudo actualizar Venta::estado_api', [
                'venta_id' => $venta->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    private function mensajes(?C $c): array
    {
        if (!$c || !$c->mensajes) return [];
        $salida = [];
        foreach (['recepcion', 'autorizacion'] as $clave) {
            $hist = $c->mensajes[$clave] ?? [];
            $ultimo = $hist ? end($hist) : null;
            foreach (($ultimo['mensajes'] ?? []) as $m) {
                $salida[] = $m;
            }
        }
        return $salida;
    }
}