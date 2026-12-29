<?php


namespace App\Services\Reportes;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ValorInventarioService
{
    /** Días para considerar "próximo a vencer" */
    const DIAS_PROXIMO_VENCER = 30;

    public function consulta(Request $request): array
    {
        $user = User::findOrFail(auth()->id());

        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $sucursalesIds   = $sucursales->pluck('id');

        $sucursalId = $request->input('sucursal_id', $defaultSucursal?->id);

        if ($sucursalId && $sucursalId !== 'todas') {
            if (!$sucursalesIds->contains((int) $sucursalId)) {
                $sucursalId = $defaultSucursal?->id;
            }
        }

        $buscar = trim((string) $request->input('buscar', ''));
        $soloConStock = $request->boolean('solo_con_stock', true);

        $filas = $this->queryBase(
            $sucursalId,
            $sucursalesIds,
            $buscar,
            $soloConStock
        );

        return [
            'filas'           => $filas,
            'totales'         => $this->calcularTotales($filas),
            'sucursalId'      => $sucursalId,
            'buscar'          => $buscar,
            'soloConStock'    => $soloConStock,
            'sucursales'      => $sucursales,
            'defaultSucursal' => $defaultSucursal,
            'otrasSucursales' => $sucursales->where('pivot.es_default', false),
            'sucursalesIds'   => $sucursalesIds,
            'diasProximoVencer' => self::DIAS_PROXIMO_VENCER,
        ];
    }

    protected function queryBase(
        $sucursalId,
        Collection $sucursalesIds,
        string $buscar,
        bool $soloConStock
    ): Collection {
        /*
         * Subquery: costo promedio ponderado por producto
         * desde ingresos del kardex (mismo fallback que rentabilidad).
         */
        $costoSub = DB::table('kardex as k')
            ->selectRaw('
                k.producto_id,
                SUM(k.cantidad * k.costo) / NULLIF(SUM(k.cantidad), 0) AS costo_promedio
            ')
            ->where('k.tipo_transaccion', 1)
            ->whereNotNull('k.costo')
            ->where('k.costo', '>', 0)
            ->groupBy('k.producto_id');

        /*
         * Subquery: datos agregados de lotes por producto + sucursal.
         * Cuenta lotes, unidades, valor y detecta próximos vencimientos.
         */
        $lotesSub = DB::table('stock_lote as sl')
            ->join('lote_productos as lp', 'lp.id', '=', 'sl.lote_producto_id')
            ->selectRaw("
                lp.producto_id,
                sl.sucursal_id,
                COUNT(DISTINCT lp.id)                                              AS lotes_count,
                SUM(sl.cantidad)                                                   AS unidades,
                SUM(
                    sl.cantidad * COALESCE(lp.costo, 0)
                )                                                                  AS valor_lotes,
                SUM(
                    CASE
                        WHEN lp.fecha_vencimiento IS NOT NULL
                         AND lp.fecha_vencimiento >= CURDATE()
                         AND lp.fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL " . self::DIAS_PROXIMO_VENCER . " DAY)
                        THEN sl.cantidad
                        ELSE 0
                    END
                )                                                                  AS unidades_proximas_vencer,
                MIN(
                    CASE
                        WHEN lp.fecha_vencimiento IS NOT NULL
                         AND lp.fecha_vencimiento >= CURDATE()
                        THEN lp.fecha_vencimiento
                        ELSE NULL
                    END
                )                                                                  AS fecha_proximo_vencer,
                SUM(
                    CASE
                        WHEN lp.fecha_vencimiento IS NOT NULL
                         AND lp.fecha_vencimiento < CURDATE()
                        THEN sl.cantidad
                        ELSE 0
                    END
                )                                                                  AS unidades_vencidas
            ")
            ->where('sl.cantidad', '>', 0)
            ->groupBy('lp.producto_id', 'sl.sucursal_id');

        // Filtro de sucursal para la subquery
        if ($sucursalId && $sucursalId !== 'todas') {
            $lotesSub->where('sl.sucursal_id', (int) $sucursalId);
        } else {
            $lotesSub->whereIn('sl.sucursal_id', $sucursalesIds);
        }

        /*
         * Query principal: agrupa por producto (suma lotes entre sucursales
         * si el filtro es "todas").
         */
        $query = DB::table('productos as p')
            ->joinSub($lotesSub, 'ls', 'ls.producto_id', '=', 'p.id')
            ->leftJoinSub($costoSub, 'cp', 'cp.producto_id', '=', 'p.id')
            ->groupBy('p.id', 'p.codigo', 'p.nombre')
            ->selectRaw("
                p.id                                              AS producto_id,
                p.codigo                                          AS codigo,
                p.nombre                                          AS nombre,
                SUM(ls.lotes_count)                               AS lotes_count,
                SUM(ls.unidades)                                  AS unidades,
                SUM(ls.unidades_proximas_vencer)                  AS unidades_proximas_vencer,
                SUM(ls.unidades_vencidas)                         AS unidades_vencidas,
                MIN(ls.fecha_proximo_vencer)                      AS fecha_proximo_vencer,
                COALESCE(MAX(cp.costo_promedio), 0)               AS costo_unitario,
                SUM(ls.unidades) * COALESCE(MAX(cp.costo_promedio), 0) AS valor_total
            ");

        // Filtro de búsqueda (código o nombre)
        if ($buscar !== '') {
            $query->where(function ($q) use ($buscar) {
                $q->where('p.codigo', 'LIKE', "%{$buscar}%")
                  ->orWhere('p.nombre', 'LIKE', "%{$buscar}%");
            });
        }

        // Solo con stock
        if ($soloConStock) {
            $query->havingRaw('SUM(ls.unidades) > 0');
        }

        return $query
            ->orderByDesc('valor_total')
            ->get()
            ->map(function ($fila) {
                foreach ([
                    'costo_unitario', 'valor_total',
                ] as $campo) {
                    $fila->$campo = (float) $fila->$campo;
                }
                $fila->unidades                 = (int) $fila->unidades;
                $fila->lotes_count              = (int) $fila->lotes_count;
                $fila->unidades_proximas_vencer = (int) $fila->unidades_proximas_vencer;
                $fila->unidades_vencidas        = (int) $fila->unidades_vencidas;

                $fila->valor_proximo_vencer = $fila->unidades_proximas_vencer * $fila->costo_unitario;
                $fila->valor_vencido        = $fila->unidades_vencidas * $fila->costo_unitario;

                $fila->tiene_alerta_vencimiento = $fila->unidades_proximas_vencer > 0;
                $fila->tiene_vencidos           = $fila->unidades_vencidas > 0;

                return $fila;
            });
    }

    protected function calcularTotales(Collection $filas): array
    {
        return [
            'productos_count'         => $filas->count(),
            'lotes_count'             => $filas->sum('lotes_count'),
            'unidades'                => $filas->sum('unidades'),
            'valor_total'             => $filas->sum('valor_total'),
            'unidades_proximas_vencer'=> $filas->sum('unidades_proximas_vencer'),
            'unidades_vencidas'       => $filas->sum('unidades_vencidas'),
            'valor_proximo_vencer'    => $filas->sum('valor_proximo_vencer'),
            'valor_vencido'           => $filas->sum('valor_vencido'),
        ];
    }
}