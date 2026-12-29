<?php


namespace App\Services\Reportes;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VentasPorProductoService
{
    /** IVA Ecuador 15% */
    const FACTOR_IVA = 1.15;

    /** Opciones válidas de ordenamiento */
    const ORDENAMIENTOS = [
        'unidades'      => 'Unidades vendidas',
        'ingreso_neto'  => 'Ingresos netos',
        'margen_bruto'  => 'Ganancia',
    ];

    public function consulta(Request $request): array
    {
        $user = User::findOrFail(auth()->id());

        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $sucursalesIds   = $sucursales->pluck('id');

        $desde = $request->input('desde', now()->startOfMonth()->format('Y-m-d'));
        $hasta = $request->input('hasta', now()->format('Y-m-d'));

        $sucursalId = $request->input('sucursal_id', $defaultSucursal?->id);

        if ($sucursalId && $sucursalId !== 'todas') {
            if (!$sucursalesIds->contains((int) $sucursalId)) {
                $sucursalId = $defaultSucursal?->id;
            }
        }

        // Ordenamiento (whitelist)
        $ordenarPor = $request->input('ordenar_por', 'unidades');
        if (!array_key_exists($ordenarPor, self::ORDENAMIENTOS)) {
            $ordenarPor = 'unidades';
        }

        $filas = $this->queryBase(
            $desde,
            $hasta,
            $sucursalId,
            $sucursalesIds,
            $ordenarPor
        );

        $totales = $this->calcularTotales($filas);

        // Calcular participación % una vez tenemos el total
        $filas->each(function ($fila) use ($totales) {
            $fila->participacion_porcentaje = $totales['ingreso_neto'] > 0
                ? round(($fila->ingreso_neto / $totales['ingreso_neto']) * 100, 2)
                : 0.0;
        });

        return [
            'filas'           => $filas,
            'totales'         => $totales,
            'desde'           => $desde,
            'hasta'           => $hasta,
            'sucursalId'      => $sucursalId,
            'sucursales'      => $sucursales,
            'defaultSucursal' => $defaultSucursal,
            'otrasSucursales' => $sucursales->where('pivot.es_default', false),
            'sucursalesIds'   => $sucursalesIds,
            'ordenarPor'      => $ordenarPor,
            'ordenamientos'   => self::ORDENAMIENTOS,
        ];
    }

    protected function queryBase(
        string $desde,
        string $hasta,
        $sucursalId,
        Collection $sucursalesIds,
        string $ordenarPor
    ): Collection {
        $factor = self::FACTOR_IVA;

        /*
         * Subquery de costo promedio por producto desde kardex (ingresos).
         * Mismo patrón que RentabilidadProductoService para evitar
         * ONLY_FULL_GROUP_BY.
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

        $query = DB::table('producto_venta as pv')
            ->join('ventas as v', 'v.id', '=', 'pv.venta_id')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->leftJoinSub($costoSub, 'cp', 'cp.producto_id', '=', 'pv.producto_id')
            ->where('v.estado', 1)
            ->whereDate('v.fecha_hora', '>=', $desde)
            ->whereDate('v.fecha_hora', '<=', $hasta);

        if ($sucursalId && $sucursalId !== 'todas') {
            $query->where('v.sucursal_id', (int) $sucursalId);
        } else {
            $query->whereIn('v.sucursal_id', $sucursalesIds);
        }

        return $query
            ->groupBy('p.id', 'p.codigo', 'p.nombre')
            ->selectRaw("
                p.id                                              AS producto_id,
                p.codigo                                          AS codigo,
                p.nombre                                          AS nombre,
                SUM(pv.cantidad)                                  AS unidades,
                SUM(pv.cantidad * pv.precio_venta)                AS ingreso_bruto_con_iva,
                SUM(pv.descuento)                                 AS descuento_con_iva,

                SUM((pv.cantidad * pv.precio_venta) / {$factor})  AS ingreso_bruto,
                SUM(pv.descuento / {$factor})                     AS descuento_total,
                SUM(
                    ((pv.cantidad * pv.precio_venta) - pv.descuento) / {$factor}
                )                                                 AS ingreso_neto,

                SUM(pv.cantidad) * COALESCE(MAX(cp.costo_promedio), 0)      AS costo_total,

                SUM(
                    ((pv.cantidad * pv.precio_venta) - pv.descuento) / {$factor}
                ) - (SUM(pv.cantidad) * COALESCE(MAX(cp.costo_promedio), 0)) AS margen_bruto
            ")
            ->orderByDesc($ordenarPor)
            ->get()
            ->map(function ($fila) {
                foreach ([
                    'ingreso_bruto_con_iva', 'descuento_con_iva',
                    'ingreso_bruto', 'descuento_total',
                    'ingreso_neto', 'costo_total', 'margen_bruto',
                ] as $campo) {
                    $fila->$campo = (float) $fila->$campo;
                }
                $fila->unidades = (int) $fila->unidades;

                $fila->margen_porcentaje = $fila->ingreso_neto > 0
                    ? round(($fila->margen_bruto / $fila->ingreso_neto) * 100, 2)
                    : 0.0;

                $fila->precio_promedio_unitario = $fila->unidades > 0
                    ? round($fila->ingreso_neto / $fila->unidades, 2)
                    : 0.0;

                $fila->costo_promedio_unitario = $fila->unidades > 0
                    ? round($fila->costo_total / $fila->unidades, 2)
                    : 0.0;

                return $fila;
            });
    }

    protected function calcularTotales(Collection $filas): array
    {
        $ingresoNeto = $filas->sum('ingreso_neto');
        $costoTotal  = $filas->sum('costo_total');
        $margen      = $filas->sum('margen_bruto');

        // Top productos (para KPIs)
        $topUnidades = $filas->sortByDesc('unidades')->first();
        $topGanancia = $filas->sortByDesc('margen_bruto')->first();

        return [
            'unidades'          => $filas->sum('unidades'),
            'ingreso_bruto'     => $filas->sum('ingreso_bruto'),
            'descuento_total'   => $filas->sum('descuento_total'),
            'ingreso_neto'      => $ingresoNeto,
            'costo_total'       => $costoTotal,
            'margen_bruto'      => $margen,
            'margen_porcentaje' => $ingresoNeto > 0
                ? round(($margen / $ingresoNeto) * 100, 2)
                : 0.0,
            'productos_count'   => $filas->count(),
            'top_unidades'      => $topUnidades,
            'top_ganancia'      => $topGanancia,
        ];
    }
}