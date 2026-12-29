<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Marca;
use App\Models\Presentacione;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-producto|crear-producto|editar-producto|eliminar-producto',['only'=>['index']]);
        $this->middleware('permission:crear-producto',['only'=>['create','store','registroExitoso']]);
        $this->middleware('permission:editar-producto',['only'=>['edit','update']]);
        $this->middleware('permission:eliminar-producto',['only'=>['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::select(
            'id',
            'codigo',
            'nombre',
            'ubicacion',
            'estado',
            'stock',
            'descripcion',
            'fecha_vencimiento',
            'regsan',
            'img_path',
            'marca_id',
            'presentacione_id'
        )
        ->with([
            'marca.caracteristica:id,nombre',
            'presentacione.caracteristica:id,nombre',
            'categorias.caracteristica:id,nombre'
        ])  ->orderBy('nombre', 'asc')
            ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });
        
        $productosIds = $productos->pluck('id');
        
        // LOTES agrupados por producto
        $lotes = DB::table('lote_productos')
            ->whereIn('producto_id', $productosIds)
            ->get()
            ->groupBy('producto_id');

        // IDs de lotes
        $lotesIds = $lotes->flatten()->pluck('id');

        // STOCK LOTES
        $stockLotes = DB::table('stock_lote')
            ->whereIn('lote_producto_id', $lotesIds)
            ->where('cantidad', '>', 0)
            ->whereNotNull('ubicacion')     
            ->where('ubicacion', '!=', '') 
            ->get();

        // MAPEAR UBICACIONES POR PRODUCTO
        $ubicacionesP = [];

        foreach ($lotes as $productoId => $lotesProducto) {

            $ids = $lotesProducto->pluck('id');

            $ubicaciones = $stockLotes
                ->whereIn('lote_producto_id', $ids)
                ->pluck('ubicacion')
                ->unique()
                ->values()
                ->toArray();

            $ubicacionesP[$productoId] = $ubicaciones;
        }

        return view('producto.index', compact('productos','ubicacionesP'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $marcas = Marca::join('caracteristicas as c','marcas.caracteristica_id','=','c.id') 
                ->select('marcas.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        $presentaciones = Presentacione::join('caracteristicas as c','presentaciones.caracteristica_id','=','c.id')
                ->select('presentaciones.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        $categorias = Categoria::join('caracteristicas as c','categorias.caracteristica_id','=','c.id')
                ->select('categorias.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        return view('producto.create', compact('marcas', 'presentaciones','categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductoRequest $request)
    {
       // \Log::info('STORE START: ' . now()->format('H:i:s.u'));
        try{
            DB::beginTransaction();
          //  \Log::info('AFTER beginTransaction: ' . now()->format('H:i:s.u'));
            $producto = new Producto();
            if($request->hasFile('img_path')){
                $name = $producto->handleUploadImage($request->file('img_path'));
            }else{
                $name =  null;
            }
           // \Log::info('AFTER image handling: ' . now()->format('H:i:s.u'));
            $producto->fill([
                'codigo'=>$request->codigo,
                'nombre'=>$request->nombre,
                'descripcion'=>$request->descripcion,
                'fecha_vencimiento'=>$request->fecha_vencimiento,
                'img_path'=>$name,
                'marca_id'=>$request->marca_id,
                'presentacione_id'=>$request->presentacione_id,
                'regsan'=>$request->regsan,
                'ubicacion'=>$request->ubicacion,
            ]);
            $producto->save();
           // \Log::info('AFTER save: ' . now()->format('H:i:s.u'));
            
            //Categorias
            /* $categorias = $request->get('categorias');
            $producto->categorias()->attach($categorias); */
            $categorias = $request->input('categorias', []);

            if (!empty($categorias)) {
                $producto->categorias()->sync($categorias);
            }
           // \Log::info('AFTER sync categorias: ' . now()->format('H:i:s.u'));
            
            DB::commit();

           // \Log::info('AFTER commit: ' . now()->format('H:i:s.u'));

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Producto registrado correctamente',
                    'product' => [
                        'id' => $producto->id,
                        'codigo' => $producto->codigo,
                        'nombre' => $producto->nombre,
                        'img_path' => $producto->img_path,
                    ],
                    'urls' => [
                        'show' => route('productos.show', $producto),
                        'index' => route('productos.index'),
                        'create' => route('productos.create'),
                    ],
                    'image_url' => $producto->img_path
                        ? asset('storage/productos/'.$producto->img_path)
                        : null,
                ], 201);
            }

            return redirect()
            ->route('productos.registro-exitoso', $producto->id)
            ->with('success', 'Producto registrado correctamente');

        } catch (Exception $ex) {
            DB::rollBack();
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al registrar el producto',
                ], 500);
            }
            return redirect()
            ->route('productos.index')
            ->with('error', 'Error al registrar el producto');
        }
        //return redirect()->route('productos.index')->with('success','Producto registrado exitosamente');
        
    }

    /**
     * Vista mínima tras crear un producto (evita cargar el detalle completo).
     */
    public function registroExitoso(Producto $producto)
    {
        $producto = Producto::query()
            ->select('id', 'codigo', 'nombre', 'img_path')
            ->whereKey($producto->getKey())
            ->firstOrFail();

        return view('producto.registro-exitoso', compact('producto'));
    }

    public function ubicacionReferencial(Producto $producto)
    {
        return response()->json([
            'producto_id' => $producto->id,
            'ubicacion' => $producto->ubicacion,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return view('producto.show', [
            'producto' => $producto->load([
                'marca:id,caracteristica_id',
                'marca.caracteristica:id,nombre',
                'presentacione:id,caracteristica_id',
                'presentacione.caracteristica:id,nombre',
                'categorias:id,caracteristica_id',
                'categorias.caracteristica:id,nombre',
            ])
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $marcas = Marca::join('caracteristicas as c','marcas.caracteristica_id','=','c.id') 
                ->select('marcas.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        $presentaciones = Presentacione::join('caracteristicas as c','presentaciones.caracteristica_id','=','c.id')
                ->select('presentaciones.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        $categorias = Categoria::join('caracteristicas as c','categorias.caracteristica_id','=','c.id')
                ->select('categorias.id as id','c.nombre as nombre')
                ->where('c.estado',1)
                ->get();
        return view('producto.edit', compact('producto','marcas','presentaciones','categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
         try{
            DB::beginTransaction();
            
            if($request->hasFile('img_path')){
                $name = $producto->handleUploadImage($request->file('img_path'));
                
                if(Storage::disk('public')->exists('productos/'.$producto->img_path)){
                    Storage::disk('public')->delete('productos/'.$producto->img_path);
                }
            }else{
                $name =  $producto->img_path;
            }
            $producto->fill([
                'codigo'=>$request->codigo,
                'nombre'=>$request->nombre,
                'descripcion'=>$request->descripcion,
                'fecha_vencimiento'=>$request->fecha_vencimiento,
                'img_path'=>$name,
                'marca_id'=>$request->marca_id,
                'presentacione_id'=>$request->presentacione_id,
                'regsan'=>$request->regsan,
                'ubicacion'=>$request->ubicacion,
            ]);
            $producto->save();
            
            //Categorias
            $categorias = $request->get('categorias');
            $producto->categorias()->sync($categorias);
            
            
            DB::commit();
        } catch (Exception $ex) {
            DB::rollBack();
        }
        
        return redirect()->route('productos.index')->with('success','Producto editado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $producto = Producto:: find($id);
        if($producto->estado == 1){
            Producto::where('id',$producto->id)
                ->update([
                    'estado' => 0
                ]);
            $message='Producto eliminado exitosamente';
        }else{
            Producto::where('id',$producto->id)
                ->update([
                    'estado' => 1
                ]);
            $message='Producto restaurado exitosamente';
        }
        
        return redirect()->route('productos.index')->with('success',$message);
    }

    public function getPrecioVenta($id)
    {
        $precio = DB::table('precio_productos')
            ->where('producto_id', $id)
            ->value('pvp');

        return response()->json([
            'pvp' => $precio ?? 0
        ]);
    }

    private function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }
}
