<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSucursalRequest;
use App\Http\Requests\UpdateSucursalRequest;
use App\Models\Sucursal;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class SucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sucursales = Sucursal::all();
        return view('sucursal.index',compact('sucursales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sucursal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSucursalRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $data = $request->validated();
            $data['usuario_id'] = auth()->id(); 

            Sucursal::create($data);
            
            DB::commit();
        } catch (Exception $exc) {
            //echo $exc->getTraceAsString();
            DB::rollBack();
        }
        return redirect()->route('sucursales.index')->with('success','Sucursal registrada exitosamente');

        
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
    public function edit(Sucursal $sucursale)
    {
        return view('sucursal.edit',['sucursale' => $sucursale]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSucursalRequest $request, Sucursal $sucursale)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            
            $data['usuario_id'] = auth()->id();

            $sucursale->update($data);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('sucursales.index')
            ->with('success', 'Sucursal actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sucursal = Sucursal:: find($id);
        if($sucursal->estado == 1){
            Sucursal::where('id',$sucursal->id)
                ->update([
                    'estado' => 0
                ]);
            $message='Sucursal eliminada exitosamente';
        }else{
            Sucursal::where('id',$sucursal->id)
                ->update([
                    'estado' => 1
                ]);
            $message='Sucursal restaurada exitosamente';
        }
        
        return redirect()->route('sucursales.index')->with('success',$message);
    }
}
