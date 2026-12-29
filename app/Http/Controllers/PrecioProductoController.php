<?php

namespace App\Http\Controllers;

use App\Models\PrecioProducto;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrecioProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::where('estado', 1)
            ->with(['precioActual.usuario'])
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        return view('precioproducto.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($producto_id)
    {
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'pvp' => 'nullable|numeric|min:0',
            'p2' => 'nullable|numeric|min:0',
            'p3' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            // 1. Desactivar precio actual
            DB::table('precio_productos')
                ->where('producto_id', $request->producto_id)
                ->where('activo', true)
                ->update([
                    'activo' => false,
                    'updated_at' => now()
                ]);

            // 2. Crear nuevo (histórico)
            DB::table('precio_productos')->insert([
                'producto_id' => $request->producto_id,
                'pvp' => $request->pvp ?? 0,
                'p2' => $request->p2 ?? 0,
                'p3' => $request->p3 ?? 0,
                'user_id' => auth()->id(),
                'activo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('precioproductos.index')
                ->with('success', 'Precio actualizado correctamente');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->with('error', 'Error al guardar el precio')
                ->withInput();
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
    public function edit($producto_id)
    {
        $producto = Producto::findOrFail($producto_id);

        $precioActual = DB::table('precio_productos')
            ->where('producto_id', $producto->id)
            ->where('activo', true)
            ->latest()
            ->first();

        return view('precioproducto.create', compact('producto', 'precioActual'));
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

    public function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }
}
