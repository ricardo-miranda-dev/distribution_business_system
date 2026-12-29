<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Proveedore;
use App\Models\Comprobante;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreCompraRequest;
use App\Models\CompraItemBorrador;
use Carbon\Carbon;
use Exception;

class CompraController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ver-compra|crear-compra|editar-compra|eliminar-compra',['only'=>['index']]);
        $this->middleware('permission:crear-compra',['only'=>['create','store']]);
        $this->middleware('permission:mostrar-compra',['only'=>['edit','update']]);
        $this->middleware('permission:eliminar-compra',['only'=>['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compras = Compra::with('comprobante','proveedore.persona')
                ->where('estado',1)
                ->latest()
                ->get();
        return view('compra.index',compact('compras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // =========================
        // COMPROBANTES
        // =========================
        $comprobantes = Comprobante::select('id', 'tipo_comprobante')
                        ->where('esquema','COM')
                        ->get();
        $proveedores = Proveedore::whereHas('persona',function($query){
            $query->where('estado',1);
        })->get();
        $productos = Producto::where('estado',1)->get();
        $sucursales = auth()->user()->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);

        $otrasSucursales = $sucursales->where('pivot.es_default', false);
        return view('compra.create', compact('proveedores','comprobantes','productos','otrasSucursales','defaultSucursal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompraRequest $request)
    {
        // =========================
        // Items ACTIVOS del borrador (pendientes y error)
        // =========================
        $borradorItems = CompraItemBorrador::where('user_id', auth()->id())
            ->activos()
            ->get();

        try {
            DB::beginTransaction();
            
            $compra = Compra::create($request->validated());
            
            $arrayProduco_id = $request->get('arrayidproducto');
            $arrayCantidad = $request->get('arraycantidad');
            $arrayPrecioCompra = $request->get('arraypreciocompra');
            $arrayPrecioVenta = $request->get('arrayprecioventa');
            $arrayLote = $request->get('array_lote');
            $arrayVencimiento = $request->get('array_vencimiento');
            $arrayUbicacion = $request->get('array_ubicacion');
            
            $sizeArray = count($arrayProduco_id);
            $cont = 0;
            if (
                count($arrayProduco_id) !== count($arrayCantidad) ||
                count($arrayProduco_id) !== count($arrayLote)
            ) {
                throw new \Exception('Error en arrays de compra');
            }
            while($cont<$sizeArray){
                $compraProducto = DB::table('compra_producto')->insertGetId([
                    'compra_id' => $compra->id,
                    'producto_id' => $arrayProduco_id[$cont],
                    'cantidad' => $arrayCantidad[$cont],
                    'precio_compra' => $arrayPrecioCompra[$cont],
                    'precio_venta' => $arrayPrecioVenta[$cont],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $producto = Producto::find($arrayProduco_id[$cont]);
                $stockActual = $producto->stock;
                $stocNuevo = intval($arrayCantidad[$cont]);
                $Stock = $stockActual+$stocNuevo;

                $loteId = DB::table('lote_productos')->insertGetId([
                    'producto_id' => $arrayProduco_id[$cont],
                    'compra_producto_id' => $compraProducto,
                    'codigo_lote' => $arrayLote[$cont],
                    'fecha_vencimiento' => $arrayVencimiento[$cont],
                    'cantidad' => $arrayCantidad[$cont],
                    'costo' => $arrayPrecioCompra[$cont],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('kardex')->insert([
                    'producto_id' => $arrayProduco_id[$cont],
                    'lote_producto_id' => $loteId,
                    'cantidad' => $arrayCantidad[$cont],
                    'tipo_transaccion' => 1, 
                    'bodega_origen_id' => null,
                    'bodega_destino_id' => $request->sucursal_id, 
                    'costo' => $arrayPrecioCompra[$cont],
                    'observacion' => 'Ingreso por compra',
                    'referencia_tipo' => 'compra',
                    'referencia_id' => $compra->id,
                    'usuario_id' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $stock = DB::table('stocks')
                    ->where('producto_id', $arrayProduco_id[$cont])
                    ->where('sucursal_id', $request->sucursal_id)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    DB::table('stocks')
                        ->where('id', $stock->id)
                        ->increment('cantidad', $arrayCantidad[$cont]);
                } else {
                    DB::table('stocks')->insert([
                        'producto_id' => $arrayProduco_id[$cont],
                        'sucursal_id' => $request->sucursal_id,
                        'cantidad' => $arrayCantidad[$cont],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                
                $ubicacion = $arrayUbicacion[$cont] ?? 'GENERAL';

                $stockLote = DB::table('stock_lote')
                    ->where('lote_producto_id', $loteId)
                    ->where('sucursal_id', $request->sucursal_id)
                    ->where('ubicacion', $ubicacion)
                    ->lockForUpdate()
                    ->first();

                if ($stockLote) {
                    DB::table('stock_lote')
                        ->where('id', $stockLote->id)
                        ->increment('cantidad', $arrayCantidad[$cont]);
                } else {
                    DB::table('stock_lote')->insert([
                        'lote_producto_id' => $loteId,
                        'sucursal_id' => $request->sucursal_id,
                        'ubicacion' => $ubicacion,
                        'cantidad' => $arrayCantidad[$cont],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('productos')
                        ->where('id',$producto->id)
                        ->update([
                            'stock' => $Stock
                        ]);
                $cont++;
            }          
            
            
            DB::commit();

            // =========================
            // MARCAR ITEMS COMO PROCESADOS
            // =========================
            try {
                CompraItemBorrador::whereIn('id', $borradorItems->pluck('id'))
                    ->update([
                        'estado'        => CompraItemBorrador::ESTADO_PROCESADO,
                        'error_detalle' => null,
                    ]);
            } catch (\Throwable $e) {
                \Log::warning('No se pudo marcar items de borrador de compra como procesados', [
                    'user_id' => auth()->id(),
                    'ids'     => $borradorItems->pluck('id'),
                    'error'   => $e->getMessage(),
                ]);
            }

        } catch (Exception $exc) {
           
            DB::rollBack();

            // =========================
            // MARCAR ITEMS COMO ERROR
            // =========================
            try {
                CompraItemBorrador::whereIn('id', $borradorItems->pluck('id'))
                    ->update([
                        'estado'        => CompraItemBorrador::ESTADO_ERROR,
                        'error_detalle' => $exc->getMessage(),
                    ]);
            } catch (\Throwable $e2) {
                \Log::warning('No se pudo marcar items de borrador de compra como error', [
                    'user_id' => auth()->id(),
                    'ids'     => $borradorItems->pluck('id'),
                    'error'   => $e2->getMessage(),
                ]);
            }

            throw $exc;
        }
        
        return redirect()->route('compras.index')->with('success','Compra registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Compra $compra)
    {       
        $compra->load([
            'compraProductos.producto',
            'compraProductos.lotes.stockLotes'
        ]);

        return view('compra.show', compact('compra'));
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
        Compra::where('id',$id)
            ->update([
                'estado'=> 0
            ]);
        return redirect()->route('compras.index')->with('success','Compra eliminada');
    }

    // ============================================================
    // BORRADOR DE ITEMS DE COMPRA (persistencia simple por usuario)
    // ============================================================

    /**
     * GET /compras/borrador-items
     * Devuelve los items ACTIVOS del borrador del usuario.
     * (pendientes y error; los procesados NO se muestran)
     */
    public function getBorradorItems()
    {
        $items = CompraItemBorrador::with(['producto'])
            ->where('user_id', auth()->id())
            ->activos()
            ->orderBy('orden_fila')
            ->get()
            ->map(function ($item) {
                return [
                    'id'                => $item->id,
                    'producto_id'       => $item->producto_id,
                    'producto_codigo'   => $item->producto?->codigo,
                    'producto_nombre'   => $item->producto?->nombre,
                    'cantidad'          => (int) $item->cantidad,
                    'codigo_lote'       => $item->codigo_lote,
                    'fecha_vencimiento' => $item->fecha_vencimiento?->format('Y-m-d'),
                    'ubicacion'         => $item->ubicacion,
                    'precio_compra'     => (float) $item->precio_compra,
                    'precio_venta'      => (float) $item->precio_venta,
                    'orden_fila'        => (int) $item->orden_fila,
                    'estado'            => (int) $item->estado,
                    'estado_texto'      => $item->estado_texto,
                    'error_detalle'     => $item->error_detalle,
                ];
            });

        return response()->json([
            'success' => true,
            'items'   => $items,
        ]);
    }

    /**
     * POST /compras/borrador-items
     * Crea un nuevo item en el borrador del usuario.
     * (En compras cada "Agregar" es una nueva fila, no hay upsert)
     */
    public function storeBorradorItem(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'producto_id'       => 'required|exists:productos,id',
            'cantidad'          => 'required|integer|min:1',
            'codigo_lote'       => 'required|string|max:100',
            'fecha_vencimiento' => 'required|date',
            'ubicacion'         => 'required|string|max:255',
            'precio_compra'     => 'required|numeric|min:0',
            'precio_venta'      => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $userId = auth()->id();

        $siguienteOrden = (int) CompraItemBorrador::where('user_id', $userId)
            ->activos()
            ->max('orden_fila') + 1;

        $item = CompraItemBorrador::create([
            'user_id'           => $userId,
            'producto_id'       => $request->producto_id,
            'cantidad'          => $request->cantidad,
            'codigo_lote'       => $request->codigo_lote,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'ubicacion'         => $request->ubicacion,
            'precio_compra'     => $request->precio_compra,
            'precio_venta'      => $request->precio_venta,
            'orden_fila'        => $siguienteOrden,
            'estado'            => CompraItemBorrador::ESTADO_PENDIENTE,
        ]);

        return response()->json([
            'success' => true,
            'item'    => [
                'id'            => $item->id,
                'estado'        => (int) $item->estado,
                'estado_texto'  => $item->estado_texto,
                'error_detalle' => $item->error_detalle,
            ],
        ]);
    }

    /**
     * PUT /compras/borrador-items/{id}
     * Actualiza un item activo del borrador (por si en el futuro se permite editar).
     */
    public function updateBorradorItem(Request $request, $id)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'cantidad'          => 'required|integer|min:1',
            'codigo_lote'       => 'required|string|max:100',
            'fecha_vencimiento' => 'required|date',
            'ubicacion'         => 'required|string|max:255',
            'precio_compra'     => 'required|numeric|min:0',
            'precio_venta'      => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $item = CompraItemBorrador::where('user_id', auth()->id())
            ->where('id', $id)
            ->activos()
            ->first();

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item no encontrado'], 404);
        }

        $item->update([
            'cantidad'          => $request->cantidad,
            'codigo_lote'       => $request->codigo_lote,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'ubicacion'         => $request->ubicacion,
            'precio_compra'     => $request->precio_compra,
            'precio_venta'      => $request->precio_venta,
            // Al actualizar, reactivamos a pendiente y limpiamos error
            'estado'            => CompraItemBorrador::ESTADO_PENDIENTE,
            'error_detalle'     => null,
        ]);

        return response()->json([
            'success' => true,
            'item'    => [
                'id'            => $item->id,
                'estado'        => (int) $item->estado,
                'estado_texto'  => $item->estado_texto,
                'error_detalle' => $item->error_detalle,
            ],
        ]);
    }

    /**
     * DELETE /compras/borrador-items/{id}
     * Elimina físicamente un item ACTIVO del borrador del usuario.
     */
    public function deleteBorradorItem($id)
    {
        CompraItemBorrador::where('user_id', auth()->id())
            ->where('id', $id)
            ->activos()
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * PATCH /compras/borrador-items/{id}/orden
     * Actualiza orden_fila de un item activo del borrador.
     */
    public function updateBorradorItemOrden(Request $request, $id)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'orden_fila' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        CompraItemBorrador::where('user_id', auth()->id())
            ->where('id', $id)
            ->activos()
            ->update(['orden_fila' => $request->orden_fila]);

        return response()->json(['success' => true]);
    }

    /**
     * DELETE /compras/borrador-items
     * Limpia todos los items ACTIVOS del borrador del usuario.
     * Los procesados NO se tocan (historial).
     */
    public function clearBorradorItems()
    {
        CompraItemBorrador::where('user_id', auth()->id())
            ->activos()
            ->delete();

        return response()->json(['success' => true]);
    }
}
