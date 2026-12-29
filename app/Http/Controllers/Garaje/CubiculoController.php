<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\Cubiculo;
use App\Models\TipoVehiculo;
use Illuminate\Http\Request;

class CubiculoController extends Controller
{
    public function index()
    {
        $cubiculos = Cubiculo::with('tipoVehiculo')->orderBy('codigo')->get();
        return view('garaje.cubiculos.index', compact('cubiculos'));
    }

    public function create()
    {
        $tipos = TipoVehiculo::activos()->get();
        return view('garaje.cubiculos.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:20|unique:cubiculos,codigo',
            'tipo_vehiculo_id' => 'nullable|exists:tipos_vehiculo,id',
            'zona' => 'nullable|string|max:50',
        ]);
        Cubiculo::create($request->all() + ['estado' => 'libre']);
        return redirect()->route('garaje.cubiculos.index')->with('success', 'Cubículo creado.');
    }

    public function show(Cubiculo $cubiculo)
    {
        return view('garaje.cubiculos.show', compact('cubiculo'));
    }

    public function edit(Cubiculo $cubiculo)
    {
        $tipos = TipoVehiculo::activos()->get();
        return view('garaje.cubiculos.edit', compact('cubiculo', 'tipos'));
    }

    public function update(Request $request, Cubiculo $cubiculo)
    {
        $request->validate([
            'codigo' => 'required|string|max:20|unique:cubiculos,codigo,' . $cubiculo->id,
            'tipo_vehiculo_id' => 'nullable|exists:tipos_vehiculo,id',
            'zona' => 'nullable|string|max:50',
            'estado' => 'required|in:libre,ocupado,mantenimiento',
        ]);
        $cubiculo->update($request->all());
        return redirect()->route('garaje.cubiculos.index')->with('success', 'Cubículo actualizado.');
    }

    public function destroy(Cubiculo $cubiculo)
    {
        if ($cubiculo->estado === 'ocupado') {
            return back()->with('error', 'No puedes eliminar un cubículo ocupado.');
        }
        $cubiculo->delete();
        return redirect()->route('garaje.cubiculos.index')->with('success', 'Cubículo eliminado.');
    }

    public function mapa()
{
    $cubiculos = Cubiculo::with(['tipoVehiculo', 'ticketAbierto'])
        ->orderBy('tipo_vehiculo_id')
        ->orderBy('codigo')
        ->get();

    return view('garaje.cubiculos.mapa', compact('cubiculos'));
}
}