<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function producto(Request $request)
    {
        $user = auth()->user();

        $sucursales = $user->sucursales()->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $otrasSucursales = $sucursales->where('id', '!=', optional($defaultSucursal)->id);

        $sucursalId = $request->sucursal_id ?? optional($defaultSucursal)->id;

        $sucursalesIds = $sucursales->pluck('id');

        // =========================
        // PRODUCTOS
        // =========================
        $productos = Producto::where('estado', 1)
            ->with([
                'categorias.caracteristica',
                'marca.caracteristica',
                'presentacione.caracteristica'
            ])
            ->orderBy('nombre')
            ->get();

        $productosIds = $productos->pluck('id');

        // =========================
        // STOCKS (1 sola query)
        // =========================
        $stocks = DB::table('stocks')
            ->whereIn('producto_id', $productosIds)
            ->when($sucursalId !== 'todas',
                fn($q) => $q->where('sucursal_id', $sucursalId),
                fn($q) => $q->whereIn('sucursal_id', $sucursalesIds)
            )
            ->get()
            ->groupBy('producto_id');

        // =========================
        // LOTES (1 sola query)
        // =========================
        $lotes = DB::table('lote_productos')
            ->whereIn('producto_id', $productosIds)
            ->get()
            ->groupBy('producto_id');

        $lotesIds = $lotes->flatten()->pluck('id');

        // =========================
        // STOCK LOTES (1 sola query)
        // =========================
        $stockLotes = DB::table('stock_lote')
            ->whereIn('lote_producto_id', $lotesIds)
            ->where('cantidad', '>', 0) 
            ->when($sucursalId !== 'todas',
                fn($q) => $q->where('sucursal_id', $sucursalId),
                fn($q) => $q->whereIn('sucursal_id', $sucursalesIds)
            )
            ->get()
            ->groupBy('lote_producto_id');

        // =========================
        // MAP FINAL
        // =========================
        $productos = $productos->map(function ($producto) use ($stocks, $lotes, $stockLotes) {

            // STOCK
            $stock_total = isset($stocks[$producto->id])
                ? $stocks[$producto->id]->sum('cantidad')
                : 0;

            // LOTES DEL PRODUCTO
            $lotesProducto = $lotes[$producto->id] ?? collect();

            // UBICACIONES
            $ubicaciones = [];

            foreach ($lotesProducto as $lote) {
                if (isset($stockLotes[$lote->id])) {
                    foreach ($stockLotes[$lote->id] as $sl) {
                        $ubicaciones[] = $sl->ubicacion;
                    }
                }
            }

            $ubicaciones = collect($ubicaciones)->unique()->values()->toArray();

            return (object)[
                'id' => $producto->id,
                'codigo' => $producto->codigo,
                'nombre' => $this->limpiarTildes($producto->nombre),
                'stock_total' => $stock_total,
                'ubicaciones' => $ubicaciones,
                'categorias' => $producto->categorias,
                'marca' => $producto->marca,
                'presentacion' => $producto->presentacione,
            ];
        });

        return view('stock.producto', compact(
            'productos',
            'defaultSucursal',
            'otrasSucursales'
        ));
    }

    public function lote(Request $request)
    {
        $user = auth()->user();

        // Sucursales del usuario
        $sucursales = $user->sucursales()->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $otrasSucursales = $sucursales->where('id', '!=', optional($defaultSucursal)->id);

        $sucursalId = $request->sucursal_id ?? optional($defaultSucursal)->id;

        // =========================
        // STOCK LOTE BASE
        // =========================
        $stockLoteQuery = DB::table('stock_lote')
                            ->where('cantidad', '>', 0);

        if ($sucursalId && $sucursalId !== 'todas') {
            $stockLoteQuery->where('sucursal_id', $sucursalId);
        } else {
            $stockLoteQuery->whereIn('sucursal_id', $sucursales->pluck('id'));
        }

        $stockLotes = $stockLoteQuery->get();

        // =========================
        // LOTES
        // =========================
        $loteIds = $stockLotes->pluck('lote_producto_id');

        $lotes = DB::table('lote_productos')
            ->whereIn('id', $loteIds)
            ->get()
            ->keyBy('id');

        // =========================
        // PRODUCTOS
        // =========================
        $productoIds = $lotes->pluck('producto_id');

        $productos = DB::table('productos')
            ->whereIn('id', $productoIds)
            ->where('estado', 1)
            ->get()
            ->keyBy('id');

        // =========================
        // SUCURSALES
        // =========================
        $sucursalesMap = DB::table('sucursal')
            ->whereIn('id', $stockLotes->pluck('sucursal_id'))
            ->get()
            ->keyBy('id');

        // =========================
        // ARMAR DATA FINAL
        // =========================
        $data = $stockLotes->map(function ($item) use ($lotes, $productos, $sucursalesMap) {

            $lote = $lotes[$item->lote_producto_id] ?? null;
            $producto = $productos[$lote->producto_id] ?? null;
            $sucursal = $sucursalesMap[$item->sucursal_id] ?? null;

            return (object)[
                'producto_nombre' => $producto ? $this->limpiarTildes($producto->nombre) : '-',
                'codigo_lote' => $lote->codigo_lote ?? '-',
                'fecha_vencimiento' => $lote->fecha_vencimiento ?? null,
                'sucursal' => $sucursal->sucursal ?? '-',
                'ubicacion' => $item->ubicacion,
                'stock' => $item->cantidad,
            ];
        });

        return view('stock.lote', [
            'lotes' => $data,
            'defaultSucursal' => $defaultSucursal,
            'otrasSucursales' => $otrasSucursales
        ]);
    }

    private function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }

}
