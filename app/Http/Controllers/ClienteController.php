<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\ClienteCategoria;
use Exception;

class ClienteController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-cliente|crear-cliente|editar-cliente|eliminar-cliente',['only'=>['index']]);
        $this->middleware('permission:crear-cliente',['only'=>['create','store']]);
        $this->middleware('permission:editar-cliente',['only'=>['edit','update']]);
        $this->middleware('permission:eliminar-cliente',['only'=>['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::with('persona.documento','categoria')
        ->orderByPersona()
        ->get()
        ->map(function ($item) {
            if ($item->persona) {
                $tildes = [
                    'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u',
                    'Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U'
                ];
                $item->persona->razon_social = str_replace(
                    array_keys($tildes),
                    array_values($tildes),
                    $item->persona->razon_social
                );
            }
            return $item;
        });
        return view('cliente.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $documentos = Documento::all();        
        $categorias = ClienteCategoria::where('estado',1)->get();
        return view('cliente.create', compact('documentos','categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClienteRequest $request)
    {
        try {
            DB::beginTransaction();
            $persona=Persona::create($request->validated());
            Cliente::create([
                'persona_id' => $persona->id,
                'cliente_categoria_id' => $request->cliente_categoria_id,
            ]);
            DB::commit();
        } catch (Exception $exc) {
            //echo $exc->getTraceAsString();
            DB::rollBack();
        }
        return redirect()->route('clientes.index')->with('success','Cliente registrado exitosamente');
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
    public function edit(Cliente $cliente)
    {
        $cliente->load('persona.documento');
        $documentos = Documento::all();
        $categorias = ClienteCategoria::where('estado',1)->get();
        return view('cliente.edit', compact('cliente','documentos','categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        try {
            DB::beginTransaction();
            
            $dataPersona = $request->validated();
            unset($dataPersona['cliente_categoria_id']);
            
            $cliente->persona->update($dataPersona);
           
            $cliente->update([
                'cliente_categoria_id' => $request->cliente_categoria_id,
            ]);
            DB::commit();
        } catch (Exception $exc) {
            //echo $exc->getTraceAsString();
            DB::rollBack();
        }
        return redirect()->route('clientes.index')->with('success','Cliente editado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cliente = Cliente:: find($id);
        if($cliente->persona->estado == 1){
            Persona::where('id',$cliente->persona->id)
                ->update([
                    'estado' => 0
                ]);
            $message='Cliente eliminado exitosamente';
        }else{
            Persona::where('id',$cliente->persona->id)
                ->update([
                    'estado' => 1
                ]);
            $message='Cliente restaurado exitosamente';
        }
        
        return redirect()->route('clientes.index')->with('success',$message);
    }

    public function storeAjax(Request $request)
    {
        try {

            DB::beginTransaction();

            $persona = Persona::create([

                'tipo_persona' => $request->tipo_persona,
                'razon_social' => $request->razon_social,
                'ciudad' => $request->ciudad,
                'telefono' => $request->telefono,
                'correo' => $request->correo,
                'direccion' => $request->direccion,

                'documento_id' => $request->documento_id,
                'numero_documento' => $request->numero_documento,

            ]);

            $cliente = Cliente::create([

                'persona_id' => $persona->id,
                'cliente_categoria_id' => $request->cliente_categoria_id,

            ]);

            DB::commit();

            return response()->json([

                'success' => true,

                'cliente' => [
                    'id' => $cliente->id,
                    'nombre' => $persona->razon_social
                ]

            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([

                'success' => false,
                'message' => $e->getMessage()

            ], 500);
        }
    }

    public function listado()
    {
        $clientes = Cliente::with('persona')
        ->orderByPersona()
        ->get()
        ->map(function ($c) {
            return [
                'id' => $c->id,
                'razon_social' => $c->persona?->razon_social ?? '',
            ];
        });

        return response()->json($clientes);
    }


}
