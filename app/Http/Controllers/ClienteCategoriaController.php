<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteCategoriaRequest;
use App\Http\Requests\UpdateClienteCategoriaRequest;
use App\Models\ClienteCategoria;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteCategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = ClienteCategoria::all();
        return view('cliecategoria.index',compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cliecategoria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClienteCategoriaRequest $request)
    {
        try {
            DB::beginTransaction();
            
            ClienteCategoria::create($request->validated());
            
            DB::commit();
        } catch (Exception $exc) {
            //echo $exc->getTraceAsString();
            DB::rollBack();
        }
        return redirect()->route('cliecategorias.index')->with('success','Categoría registrada exitosamente');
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
    public function edit(ClienteCategoria $cliecategoria)
    {
        return view('cliecategoria.edit',['cliecategoria' => $cliecategoria]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClienteCategoriaRequest $request, ClienteCategoria $cliecategoria)
    {
        ClienteCategoria::where('id',$cliecategoria->id)
                ->update($request->validated());
        return redirect()->route('cliecategorias.index')->with('success','Categoría editada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categoria = ClienteCategoria:: find($id);
        if($categoria->estado == 1){
            ClienteCategoria::where('id',$categoria->id)
                ->update([
                    'estado' => 0
                ]);
            $message='Categoría eliminada exitosamente';
        }else{
            ClienteCategoria::where('id',$categoria->id)
                ->update([
                    'estado' => 1
                ]);
            $message='Categoría restaurada exitosamente';
        }
        
        return redirect()->route('cliecategorias.index')->with('success',$message);
    }
}
