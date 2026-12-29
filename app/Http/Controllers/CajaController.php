<?php

namespace App\Http\Controllers;

use App\Models\CajaCabecera;
use App\Models\Gasto;
use App\Services\CajaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    protected $cajaService;

    public function __construct(CajaService $cajaService)
    {
        $this->cajaService = $cajaService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        // =========================
        // SUCURSALES
        // =========================
        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $otrasSucursales = $sucursales->where('pivot.es_default', false);

        $sucursalesIds = $sucursales->pluck('id');

        $cajas = CajaCabecera::with([
            'sucursal',
            'usuarioApertura',
            'usuarioCierre'
        ])
        ->get()
        ->map(function ($caja) {

            $caja->total_egresos = Gasto::where('sucursal_id', $caja->sucursal_id)
                ->whereBetween('created_at', [
                    $caja->fecha_apertura,
                    $caja->fecha_cierre ?? now()
                ])
                ->sum('valor');

            return $caja;
        });

        return view('caja.index',compact('cajas','otrasSucursales','defaultSucursal'));
    }

    public function detalle($id)
    {
        $caja = CajaCabecera::findOrFail($id);
        // Egresos REALES: desde CajaDetalle, filtrando por tipo_movimiento = 'EGRESO'
        $totalEgresos = (float) \App\Models\CajaDetalle::where('caja_id', $caja->id)
            ->where('tipo_movimiento', 'EGRESO')
            ->sum('monto_sistema');
        $esperado = $caja->total_efectivo - $totalEgresos;

        return response()->json([
            'total_efectivo' => (float) $caja->total_efectivo,
            'total_tarjeta' => (float) $caja->total_tarjeta,
            'total_transferencia' => (float) $caja->total_transferencia,
            'total_esperado' => (float) $esperado,
            'total_contado' => (float) $caja->total_contado,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function abrir(Request $request)
    {
        $request->validate([
            'sucursal_id' => 'required|integer',
            'monto_inicial' => 'nullable|numeric|min:0'
        ]);

        try {
            $caja = $this->cajaService->abrirCaja(
                $request->sucursal_id,
                auth()->id(),
                $request->monto_inicial ?? 0
            );

            return redirect()->route('cajas.index')->with('success', 'Caja abierta correctamente');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function cerrar(Request $request)
    {
        $request->validate([
            'sucursal_id' => 'required|integer',
            'total_contado' => 'required|numeric|min:0'
        ]);

        try {
            $caja = $this->cajaService->cerrarCaja(
                $request->sucursal_id,
                auth()->id(),
                $request->total_contado
            );

            return redirect()->route('cajas.index')->with('success', 'Caja cerrada correctamente');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function activa($sucursalId)
    {
        return response()->json(
            $this->cajaService->getCajaAbierta($sucursalId)
        );
    }

    public function report(Request $request)
{
    $user = auth()->user();

    $sucursales = $user->sucursales()
        ->orderByPivot('es_default', 'desc')
        ->get();

    $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
    $otrasSucursales = $sucursales->where('pivot.es_default', false);

    $query = DB::table('view_resumen_cierre as v')
        ->join('caja_cabeceras as c', 'v.codigo_caja', '=', 'c.id')
        ->leftJoin('caja_detalles as cd', function ($join) {
            $join->on('v.codigo_caja', '=', 'cd.caja_id')
                 ->where('cd.observaciones', '=', 'MONTO INICIAL');
        })
        ->select(
            'v.*',
            'c.total_contado',
            'cd.monto_sistema',
            DB::raw('(c.total_contado - v.total_fisico) as diferencia')
        );

    if ($request->filled('sucursal_id')) {
        $query->where('c.sucursal_id', $request->sucursal_id);
    }

    if ($request->filled('estado')) {
        $query->where('c.estado', $request->estado);
    }

    if ($request->filled('desde')) {
        $query->whereDate('c.fecha_apertura', '>=', $request->desde);
    }

    if ($request->filled('hasta')) {
        $query->whereDate('c.fecha_apertura', '<=', $request->hasta);
    }

    $reportes = $query->orderByDesc('v.codigo_caja')->get();

    return view('caja.report', compact(
        'reportes',
        'defaultSucursal',
        'otrasSucursales'
    ));
}

    //     public function report(Request $request)
    // {
    //     $user = auth()->user();

    //     // sucursales (igual que index)
    //     $sucursales = $user->sucursales()
    //         ->orderByPivot('es_default', 'desc')
    //         ->get();

    //     $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
    //     $otrasSucursales = $sucursales->where('pivot.es_default', false);

    //     // =========================
    //     // QUERY A LA VIEW
    //     // =========================
    //     $query = DB::table('view_resumen_cierre as v')
    //         ->join('caja_cabeceras as c', 'v.codigo_caja', '=', 'c.id')
    //         ->leftJoin('caja_detalles as cd', function ($join) {
    //          $join->on('v.codigo_caja', '=', 'cd.caja_id')
    //          ->where('cd.observaciones', '=', 'MONTO INICIAL');})
    //         ->select(
    //             'v.*',
    //             'c.total_contado',
    //             'cd.monto_sistema',
    //             DB::raw('(c.total_contado - v.total_fisico) as diferencia')
    //         );

    //     if ($request->sucursal_id) {
    //         $query->where('c.sucursal_id', $request->sucursal_id);
    //     }

    //     $reportes = $query->orderByDesc('v.codigo_caja')->get();
    //     /* $query = DB::table('view_resumen_cierre');

    //     if ($request->sucursal_id) {
    //         $query->where('codigo_sucursal', 'like', '%'.$request->sucursal_id);
    //     }
        

    //     $reportes = $query->orderByDesc('codigo_caja')->get(); */

    //     return view('caja.report', compact(
    //         'reportes',
    //         'defaultSucursal',
    //         'otrasSucursales'
    //     ));
    // }

    public function ticketCierre($id)
    {
        $caja = CajaCabecera::with(['sucursal', 'usuarioApertura', 'usuarioCierre'])->findOrFail($id);

        // Egresos REALES: desde CajaDetalle, filtrando por tipo_movimiento = 'EGRESO'
        $totalEgresos = (float) \App\Models\CajaDetalle::where('caja_id', $caja->id)
            ->where('tipo_movimiento', 'EGRESO')
            ->sum('monto_sistema');

        $totalEsperado = (float) $caja->total_efectivo - (float) $totalEgresos;
        $diferencia = (float) $caja->total_contado - $totalEsperado;

        $montoInicial = DB::table('caja_detalles')
            ->where('caja_id', $caja->id)
            ->where('observaciones', 'MONTO INICIAL')
            ->value('monto_sistema') ?? 0;

        return view('caja.ticket-cierre', compact(
            'caja', 'totalEgresos', 'totalEsperado', 'diferencia', 'montoInicial'
        ));
    }
}
