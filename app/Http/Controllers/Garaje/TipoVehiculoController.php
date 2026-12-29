<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\TipoVehiculo;
use Illuminate\Http\Request;

class TipoVehiculoController extends Controller
{
    public function index()
    {
        $tipos = TipoVehiculo::withCount(['cubiculos', 'tarifas'])->get();
        return view('garaje.tipos-vehiculo.index', compact('tipos'));
    }

    public function create()
    {
        return view('garaje.tipos-vehiculo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'codigo' => 'required|string|max:10|unique:tipos_vehiculo,codigo',
        ]);
        TipoVehiculo::create($request->only('nombre', 'codigo') + ['activo' => true]);
        return redirect()->route('garaje.tipos-vehiculo.index')
            ->with('success', 'Tipo de vehículo creado.');
    }

    public function show(TipoVehiculo $tipos_vehiculo)
    {
        return view('garaje.tipos-vehiculo.show', ['tipo' => $tipos_vehiculo]);
    }

    public function edit(TipoVehiculo $tipos_vehiculo)
    {
        return view('garaje.tipos-vehiculo.edit', ['tipo' => $tipos_vehiculo]);
    }

    public function update(Request $request, TipoVehiculo $tipos_vehiculo)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'codigo' => 'required|string|max:10|unique:tipos_vehiculo,codigo,' . $tipos_vehiculo->id,
        ]);
        $tipos_vehiculo->update($request->only('nombre', 'codigo'));
        return redirect()->route('garaje.tipos-vehiculo.index')
            ->with('success', 'Tipo de vehículo actualizado.');
    }

    public function destroy(TipoVehiculo $tipos_vehiculo)
    {
        $tipos_vehiculo->update(['activo' => !$tipos_vehiculo->activo]);
        return redirect()->route('garaje.tipos-vehiculo.index')
            ->with('success', 'Estado actualizado.');
    }
}