<?php

namespace App\Services;

use App\Models\Cubiculo;
use App\Models\Tarifa;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketService
{
    public function abrirTicket(array $data, int $userId): Ticket
    {
        return DB::transaction(function () use ($data, $userId) {
            $placa = strtoupper(trim($data['placa']));

            if (Ticket::where('placa', $placa)->where('estado', 'abierto')->exists()) {
                throw new \Exception("El vehículo {$placa} ya tiene un ticket abierto.");
            }

            $ahora = Carbon::now();
            $tarifa = $this->resolverTarifa((int) $data['tipo_vehiculo_id'], $ahora);

            if (!$tarifa) {
                throw new \Exception('No hay tarifa configurada para este tipo de vehículo en este horario.');
            }

            $cubiculo = $this->asignarCubiculo((int) $data['tipo_vehiculo_id'], $data['cubiculo_id'] ?? null);

            $ticket = Ticket::create([
                'codigo_barras'      => $this->generarCodigo(),
                'placa'              => $placa,
                'tipo_vehiculo_id'   => $data['tipo_vehiculo_id'],
                'cubiculo_id'        => $cubiculo?->id,
                'tarifa_id'          => $tarifa->id,
                'tarifa_aplicada'    => $tarifa->valor_hora,
                'fecha_hora_ingreso' => $ahora,
                'estado'             => 'abierto',
                'user_ingreso_id'    => $userId,
            ]);

            $cubiculo?->update(['estado' => 'ocupado']);

            return $ticket->fresh(['tipoVehiculo', 'cubiculo', 'tarifa']);
        });
    }

    public function resolverTarifa(int $tipoVehiculoId, Carbon $momento): ?Tarifa
    {
        $hora = $momento->format('H:i:s');

        return Tarifa::where('activa', true)
            ->where(function ($q) use ($tipoVehiculoId) {
                $q->where('tipo_vehiculo_id', $tipoVehiculoId)->orWhereNull('tipo_vehiculo_id');
            })
            ->where(function ($q) use ($hora) {
                $q->whereNull('hora_inicio')
                  ->orWhere(function ($q2) use ($hora) {
                      $q2->whereTime('hora_inicio', '<=', $hora)->whereTime('hora_fin', '>=', $hora);
                  });
            })
            ->orderByDesc('prioridad')
            ->orderByDesc('tipo_vehiculo_id')
            ->first();
    }

    private function asignarCubiculo(int $tipoVehiculoId, ?int $cubiculoId): ?Cubiculo
    {
        if ($cubiculoId) {
            return Cubiculo::where('id', $cubiculoId)->where('estado', 'libre')->firstOrFail();
        }
        return Cubiculo::where('estado', 'libre')
            ->where(function ($q) use ($tipoVehiculoId) {
                $q->where('tipo_vehiculo_id', $tipoVehiculoId)->orWhereNull('tipo_vehiculo_id');
            })
            ->orderByRaw('tipo_vehiculo_id IS NULL')
            ->first();
    }

    public function calcularCobro(Ticket $ticket, ?Carbon $salida = null): array
    {
        $salida = $salida ?? Carbon::now();
        $minutos = $ticket->fecha_hora_ingreso->diffInMinutes($salida);
        $tarifa = $ticket->tarifa;

        if ($minutos <= $tarifa->minutos_tolerancia) {
            $horas = $tarifa->fraccion_minima_horas;
        } else {
            $horas = max((int) ceil($minutos / 60), $tarifa->fraccion_minima_horas);
        }

        $subtotal = round($horas * $ticket->tarifa_aplicada, 2);
        $total = round($subtotal + $ticket->recargo, 2);

        return [
            'minutos' => $minutos,
            'horas_cobradas' => $horas,
            'tarifa_aplicada' => (float) $ticket->tarifa_aplicada,
            'subtotal' => $subtotal,
            'recargo' => (float) $ticket->recargo,
            'total' => $total,
        ];
    }

    public function cerrarTicket(Ticket $ticket, string $metodoPago, int $userId): Ticket
    {
        return DB::transaction(function () use ($ticket, $metodoPago, $userId) {
            if (!$ticket->estaAbierto()) {
                throw new \Exception('El ticket ya no está abierto.');
            }

            $calculo = $this->calcularCobro($ticket);

            $ticket->update([
                'fecha_hora_salida' => now(),
                'minutos_totales'   => $calculo['minutos'],
                'horas_cobradas'    => $calculo['horas_cobradas'],
                'subtotal'          => $calculo['subtotal'],
                'total'             => $calculo['total'],
                'metodo_pago'       => $metodoPago,
                'estado'            => 'cerrado',
                'user_salida_id'    => $userId,
            ]);

            $ticket->cubiculo?->update(['estado' => 'libre']);

            return $ticket->fresh();
        });
    }

    public function anularTicket(Ticket $ticket, string $motivo, int $userId): Ticket
    {
        return DB::transaction(function () use ($ticket, $motivo, $userId) {
            $ticket->update([
                'estado' => 'anulado',
                'motivo_anulacion' => $motivo,
                'user_anulacion_id' => $userId,
            ]);
            $ticket->cubiculo?->update(['estado' => 'libre']);
            return $ticket->fresh();
        });
    }

    private function generarCodigo(): string
    {
        do {
            $codigo = 'PARQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Ticket::where('codigo_barras', $codigo)->exists());
        return $codigo;
    }
}