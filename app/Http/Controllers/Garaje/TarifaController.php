<?php

namespace App\Http\Controllers\Garaje;

use App\Http\Controllers\Controller;
use App\Models\Tarifa;
use App\Models\TipoVehiculo;
use Illuminate\Http\Request;

class TarifaController extends Controller
{
    public function index()
    {
        $tarifas = Tarifa::with('tipoVehiculo')->orderByDesc('activa')->orderBy('nombre')->get();
        return view('garaje.tarifas.index', compact('tarifas'));
    }

    public function create()
    {
        $tipos = TipoVehiculo::activos()->get();
        return view('garaje.tarifas.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'tipo_vehiculo_id' => 'nullable|exists:tipos_vehiculo,id',
            'valor_hora' => 'required|numeric|min:0',
            'minutos_tolerancia' => 'required|integer|min:0',
            'fraccion_minima_horas' => 'required|integer|min:1',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fin' => 'nullable|date_format:H:i',
            'prioridad' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['activa'] = $request->boolean('activa', true);

        Tarifa::create($data);
        return redirect()->route('garaje.tarifas.index')->with('success', 'Tarifa creada.');
    }

    public function show(Tarifa $tarifa)
    {
        $tarifa->load('tipoVehiculo');
        return view('garaje.tarifas.show', compact('tarifa'));
    }

    public function edit(Tarifa $tarifa)
    {
        $tipos = TipoVehiculo::activos()->get();
        return view('garaje.tarifas.edit', compact('tarifa', 'tipos'));
    }

    public function update(Request $request, Tarifa $tarifa)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'tipo_vehiculo_id' => 'nullable|exists:tipos_vehiculo,id',
            'valor_hora' => 'required|numeric|min:0',
            'minutos_tolerancia' => 'required|integer|min:0',
            'fraccion_minima_horas' => 'required|integer|min:1',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fin' => 'nullable|date_format:H:i',
        ]);

        $data = $request->all();
        $data['activa'] = $request->boolean('activa', true);

        $tarifa->update($data);
        return redirect()->route('garaje.tarifas.index')->with('success', 'Tarifa actualizada.');
    }

    public function destroy(Tarifa $tarifa)
    {
        $tarifa->update(['activa' => false]);
        return redirect()->route('garaje.tarifas.index')->with('success', 'Tarifa desactivada.');
    }
}