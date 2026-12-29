<?php

namespace App\Services;

use App\Models\CajaCabecera;
use App\Models\CajaDetalle;
use Illuminate\Support\Facades\DB;

class CajaService
{
    public function getCajaAbierta($sucursalId)
    {
        return CajaCabecera::where('sucursal_id', $sucursalId)
            ->where('estado', 1)
            ->first();
    }

    public function abrirCaja($sucursalId, $userId, $montoInicial = 0)
    {
        if ($this->getCajaAbierta($sucursalId)) {
            throw new \Exception('Ya existe una caja abierta en esta sucursal');
        }

        return DB::transaction(function () use ($sucursalId, $userId, $montoInicial) {

            $caja = CajaCabecera::create([
                'sucursal_id' => $sucursalId,
                'usuario_apertura' => $userId,
                'user_id' => $userId,
                'estado' => 1
            ]);

            // monto inicial (opcional)
            if ($montoInicial > 0) {
                CajaDetalle::create([
                    'caja_id' => $caja->id,
                    'tipo_movimiento' => 'INGRESO',
                    'forma_pago' => 'EFECTIVO',
                    'monto_sistema' => $montoInicial,
                    'observaciones' => 'MONTO INICIAL'
                ]);
            }

            return $caja;
        });
    }

    public function registrarMovimiento($sucursalId, $tipo, $formaPago, $monto, $obs)
    {
        $caja = $this->getCajaAbierta($sucursalId);

        if (!$caja) {
            throw new \Exception('No hay caja abierta');
        }

        return CajaDetalle::create([
            'caja_id' => $caja->id,
            'tipo_movimiento' => $tipo,
            'forma_pago' => $formaPago,
            'monto_sistema' => $monto,
            'observaciones' => $obs
        ]);
    }

    public function cerrarCaja($sucursalId, $userId, $totalContado)
    {
        $caja = $this->getCajaAbierta($sucursalId);

        if (!$caja) {
            throw new \Exception('No hay caja abierta');
        }

        return DB::transaction(function () use ($caja, $userId, $totalContado) {

            $totales = CajaDetalle::where('caja_id', $caja->id)
                ->selectRaw("
                    SUM(CASE WHEN tipo_movimiento = 'INGRESO' AND forma_pago = 'EFECTIVO' THEN monto_sistema ELSE 0 END) as efectivo,
                    SUM(CASE WHEN tipo_movimiento = 'INGRESO' AND forma_pago = 'TARJETA' THEN monto_sistema ELSE 0 END) as tarjeta,
                    SUM(CASE WHEN tipo_movimiento = 'INGRESO' AND forma_pago = 'TRANSFERENCIA' THEN monto_sistema ELSE 0 END) as transferencia,
                    SUM(CASE WHEN tipo_movimiento = 'EGRESO' THEN monto_sistema ELSE 0 END) as egresos
                ")
                ->first();

            //$saldoFinal = ($totales->efectivo + $totales->tarjeta + $totales->transferencia) - $totales->egresos;
            $saldoFinal = ($totales->efectivo ) - $totales->egresos;

            $caja->update([
                'total_efectivo' => $totales->efectivo ?? 0,
                'total_tarjeta' => $totales->tarjeta ?? 0,
                'total_transferencia' => $totales->transferencia ?? 0,
                'total_esperado' => $saldoFinal,
                'total_contado' => $totalContado,
                'usuario_cierre' => $userId,
                'user_id' => $userId,
                'fecha_cierre' => now(),
                'estado' => 0
            ]);

            return $caja;
        });
    }
}