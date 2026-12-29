<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;
use App\Models\Sucursal;

class PosicionamientoController extends Controller
{
    /**
     * Vista principal
     */
    public function create()
    {
        $user = auth()->user();

        $sucursales = $user->sucursales()->get();

        $productos = Producto::where('estado', 1)->orderBy('nombre')->get();

        return view('posicionamiento.create', compact('productos','sucursales'));
    }

    /**
     * Ubicaciones por lote (ordenadas por reciente)
     */
    public function ubicacionesPorLote($loteId, Request $request)
    {
        $sucursalId = $request->sucursal_id;

        $ubicaciones = DB::table('stock_lote')
            ->where('lote_producto_id', $loteId)
            ->where('sucursal_id', $sucursalId)
            ->where('cantidad', '>', 0)
            ->whereNotNull('ubicacion')
            ->where('ubicacion', '!=', '')
            ->orderByDesc('updated_at')
            ->get();

        return response()->json($ubicaciones);
    }

    /**
     * Obtener stock por ubicación
     */
    public function stockPorUbicacion(Request $request)
    {
        $stock = DB::table('stock_lote')
            ->where('lote_producto_id', $request->lote_id)
            ->where('sucursal_id', $request->sucursal_id)
            ->where('ubicacion', $request->ubicacion)
            ->value('cantidad');

        return response()->json([
            'stock' => $stock ?? 0
        ]);
    }

    /**
     * Movimiento de posicionamiento
     */
    public function mover(Request $request)
    {
        try {
            DB::beginTransaction();

            $loteId = $request->lote_id;
            $sucursalId = $request->sucursal_id;
            $origen = $request->ubicacion_origen;
            $destino = $request->ubicacion_destino;
            $cantidad = (int)$request->cantidad;

            // =========================
            // VALIDACIONES
            // =========================
            if (!$loteId || !$sucursalId || !$origen || !$destino) {
                throw new \Exception('Datos incompletos');
            }

            if ($cantidad <= 0) {
                throw new \Exception('Cantidad inválida');
            }

            if ($origen === $destino) {
                throw new \Exception('La ubicación destino no puede ser igual a la origen');
            }

            // =========================
            // BLOQUEAR ORIGEN
            // =========================
            $stockOrigen = DB::table('stock_lote')
                ->where('lote_producto_id', $loteId)
                ->where('sucursal_id', $sucursalId)
                ->where('ubicacion', $origen)
                ->lockForUpdate()
                ->first();

            if (!$stockOrigen || $stockOrigen->cantidad < $cantidad) {
                throw new \Exception('Stock insuficiente en ubicación origen');
            }

            // =========================
            // RESTAR ORIGEN
            // =========================
            $nuevoStock = $stockOrigen->cantidad - $cantidad;

            if ($nuevoStock <= 0) {
                DB::table('stock_lote')
                    ->where('id', $stockOrigen->id)
                    ->delete(); // elimina basura
            } else {
                DB::table('stock_lote')
                    ->where('id', $stockOrigen->id)
                    ->update([
                        'cantidad' => $nuevoStock,
                        'updated_at' => now()
                    ]);
            }

            // =========================
            // SUMAR DESTINO
            // =========================
            $stockDestino = DB::table('stock_lote')
                ->where('lote_producto_id', $loteId)
                ->where('sucursal_id', $sucursalId)
                ->where('ubicacion', $destino)
                ->lockForUpdate()
                ->first();

            if ($stockDestino) {
                DB::table('stock_lote')
                    ->where('id', $stockDestino->id)
                    ->increment('cantidad', $cantidad);
            } else {
                DB::table('stock_lote')->insert([
                    'lote_producto_id' => $loteId,
                    'sucursal_id' => $sucursalId,
                    'ubicacion' => $destino,
                    'cantidad' => $cantidad,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('posicionamiento.create')
                ->with('success', 'Stock posicionado exitosamente');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('posicionamiento.create')
                ->with('error', $e->getMessage());
        }
    }
}