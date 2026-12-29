<?php

namespace App\Console\Commands;

use App\Models\ComprobanteElectronico as C;
use App\Models\Venta;
use App\Services\Sri\EnviadorComprobante;
use Illuminate\Console\Command;

class SriEnviar extends Command
{
    protected $signature = 'sri:enviar {venta : ID de la venta}
        {--esperar=3 : Segundos entre consultas de autorizacion}
        {--intentos=6 : Cantidad de consultas de autorizacion}';

    protected $description = 'Envia al SRI el XML firmado de una venta y espera su autorizacion';

    public function handle(): int
    {
        $venta = Venta::with('sucursal')->find($this->argument('venta'));
        if (!$venta) {
            $this->error('La venta no existe.');
            return self::FAILURE;
        }

        $c = C::where('venta_id', $venta->id)->where('tipo', '01')
            ->where('ambiente', (int) $venta->sucursal->ambiente_sri)->first();
        if (!$c) {
            $this->error('La venta no tiene comprobante. Ejecuta sri:generar-xml y sri:firmar-xml.');
            return self::FAILURE;
        }

        $envio = EnviadorComprobante::make();
        $this->line('Factura ' . $c->numeroFactura() . ' | ambiente ' . ($c->ambiente === 1 ? 'pruebas' : 'PRODUCCION') . ' | estado: ' . $c->estado);

        try {
            if (in_array($c->estado, [C::ESTADO_FIRMADO, C::ESTADO_PENDIENTE], true)) {
                $envio->enviar($c);
                $r = $this->ultimo($c, 'recepcion');
                $this->line('Recepcion: ' . ($r['estado'] ?? '?'));
                $this->imprimirMensajes($r['mensajes'] ?? []);
            } elseif ($c->estado === C::ESTADO_GENERADO) {
                $this->error('El comprobante aun no esta firmado. Ejecuta sri:firmar-xml.');
                return self::FAILURE;
            }

            // Autorizacion: el SRI pide esperar un tiempo antes de consultar
            $intentos = max(1, (int) $this->option('intentos'));
            $espera = max(1, (int) $this->option('esperar'));
            for ($i = 1; $c->estado === C::ESTADO_RECIBIDO && $i <= $intentos; $i++) {
                $this->line("Consultando autorizacion ({$i}/{$intentos})...");
                sleep($espera);
                $envio->consultar($c);
            }
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        return $this->resultado($c);
    }

    private function resultado(C $c): int
    {
        $this->newLine();
        $this->line('Clave de acceso: ' . $c->clave_acceso);

        switch ($c->estado) {
            case C::ESTADO_AUTORIZADO:
                $this->info('AUTORIZADO  n.º ' . $c->numero_autorizacion . '  (' . $c->fecha_autorizacion . ')');
                $this->imprimirMensajes($this->ultimo($c, 'autorizacion')['mensajes'] ?? []);
                return self::SUCCESS;

            case C::ESTADO_RECHAZADO:
                // El rechazo mas reciente: de la recepcion o de la autorizacion
                $rec = $this->ultimo($c, 'recepcion');
                $aut = $this->ultimo($c, 'autorizacion');
                $ultimo = ($aut['fecha'] ?? '') > ($rec['fecha'] ?? '') ? $aut : $rec;
                $this->error('RECHAZADO por el SRI');
                $this->imprimirMensajes($ultimo['mensajes'] ?? []);
                $this->line('Corrige la causa; el SRI permite reenviar con la misma clave y secuencial.');
                return self::FAILURE;

            default:
                $this->warn('Estado: ' . $c->estado . '. El SRI aun procesa el comprobante (puede tardar hasta 24 h).');
                $this->line('Vuelve a consultar con: php artisan sri:consultar ' . $c->venta_id);
                return self::SUCCESS;
        }
    }

    /** Ultima respuesta guardada de un tipo ('recepcion' | 'autorizacion'). */
    private function ultimo(C $c, string $clave): array
    {
        $mensajes = $c->mensajes ?? [];
        $historial = $mensajes[$clave] ?? [];

        return $historial ? end($historial) : [];
    }

    private function imprimirMensajes(array $mensajes): void
    {
        foreach ($mensajes as $m) {
            $extra = $m['informacionAdicional'] ? '  -  ' . $m['informacionAdicional'] : '';
            $this->line("  [{$m['tipo']}] {$m['identificador']} {$m['mensaje']}{$extra}");
        }
    }
}