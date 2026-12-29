<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Services\CajaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GastoController extends Controller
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

        $gastos = Gasto::with(['sucursal', 'user'])->get();

        return view('gasto.index',compact('gastos','otrasSucursales','defaultSucursal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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

        

        return view('gasto.create',compact('otrasSucursales','defaultSucursal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sucursal_id' => 'required|integer',
            'descripcion' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01',
        ]);

        
        $caja = $this->cajaService->getCajaAbierta($request->sucursal_id);

        if (!$caja) {
            return redirect()
                ->route('cajas.index')
                ->with('error', 'Debe abrir caja antes de registrar gastos');
        }

        try {
            DB::transaction(function () use ($request) {

                // 1. Crear gasto
                $gasto = \App\Models\Gasto::create([
                    'sucursal_id' => $request->sucursal_id,
                    'user_id' => auth()->id(),
                    'descripcion' => $request->descripcion,
                    'valor' => $request->monto
                ]);

                // 2. Registrar movimiento en caja
                $this->cajaService->registrarMovimiento(
                    $request->sucursal_id,
                    'EGRESO',
                    'EFECTIVO',
                    $request->monto,
                    'GASTO #' . $gasto->id
                );
            });

            return redirect()
                ->route('gastos.index')
                ->with('success', 'Gasto registrado correctamente');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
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
}
