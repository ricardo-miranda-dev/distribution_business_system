<?php

namespace App\Http\Controllers;

use App\Models\Anticipo;
use App\Services\CajaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnticipoController extends Controller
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

        $anticipos = Anticipo::with(['sucursal','user'])->get();
        return view('anticipo.index',compact('anticipos','otrasSucursales','defaultSucursal'));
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
        $request->validate([
            'sucursal_id' => 'required|integer',
            'monto' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string|max:255',
            'observacion' => 'nullable|string|max:255',
        ]);

        $caja = $this->cajaService->getCajaAbierta($request->sucursal_id);

        if (!$caja) {
            return redirect()
                ->route('cajas.index')
                ->with('error', 'Debe abrir caja antes de registrar anticipos');
        }

        try {
            DB::transaction(function () use ($request) {

                // 1. Crear anticipo
                $anticipo = \App\Models\Anticipo::create([
                    'sucursal_id' => $request->sucursal_id,
                    'user_id' => auth()->id(),
                    'monto' => $request->monto,
                    'descripcion' => $request->descripcion,
                    'observacion' => $request->observacion
                ]);

                // 2. Registrar en caja
                $this->cajaService->registrarMovimiento(
                    $request->sucursal_id,
                    'INGRESO',
                    'EFECTIVO',
                    $request->monto,
                    'ANTICIPO #' . $anticipo->id . ' ' . ($request->observacion ?? '')
                );
            });

            return redirect()
                ->route('anticipos.index')
                ->with('success', 'Anticipo registrado correctamente');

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
