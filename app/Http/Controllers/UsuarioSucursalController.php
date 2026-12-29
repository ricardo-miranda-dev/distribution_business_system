<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsuarioSucursalRequest;
use App\Http\Requests\UpdateUsuarioSucursalRequest;
use App\Models\Sucursal;
use App\Models\User;
use App\Models\UsuarioSucursal;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsuarioSucursalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarioSucursales = UsuarioSucursal::all();
        return view('usuarioxsucursal.index',compact('usuarioSucursales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $sucursales = Sucursal::all();
        return view('usuarioxsucursal.create',compact('users','sucursales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUsuarioSucursalRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Usuario que registra
            $data['user_reg_id'] = auth()->id();

            if ($data['es_default']) {
                UsuarioSucursal::where('user_id', $data['user_id'])
                    ->update(['es_default' => false]);
            }

            UsuarioSucursal::create($data);

            DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('usuariosxsucursales.index')
            ->with('success', 'Sucursal asignada correctamente');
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
    public function edit(UsuarioSucursal $usuariosxsucursale)
    {
        $users = User::all();
        $sucursales = Sucursal::all();
        return view('usuarioxsucursal.edit',compact('usuariosxsucursale','users','sucursales'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUsuarioSucursalRequest $request, UsuarioSucursal $usuariosxsucursale)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            $data['user_reg_id'] = auth()->id();

            if ($data['es_default']) {
                UsuarioSucursal::where('user_id', $data['user_id'])
                    ->where('id', '!=', $usuariosxsucursale->id)
                    ->update(['es_default' => false]);
            }

            $usuariosxsucursale->update($data);

            DB::commit();

        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('usuariosxsucursales.index')
            ->with('success', 'Asignación actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = UsuarioSucursal::find($id);     
        $user->delete();
        
        return redirect()->route('usuariosxsucursales.index')->with('success','Asignación eliminada exitosamente');
    }
}
