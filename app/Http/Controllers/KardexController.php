<?php

namespace App\Http\Controllers;

use App\Models\Kardex;
use App\Models\LoteProducto;
use App\Models\Producto;
use App\Models\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KardexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $productos = Producto::where('estado', 1)
        ->orderBy('nombre')
        ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        $lotes = LoteProducto::all();
        $sucursales = Sucursal::all();

        $query = Kardex::with([
            'producto',
            'lote',
            'sucursalOrigen',
            'sucursalDestino'
        ]);

        // FILTROS
        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }

        if ($request->filled('lote_producto_id')) {
            $query->where('lote_producto_id', $request->lote_producto_id);
        }

        if ($request->filled('tipo_transaccion')) {
            $query->where('tipo_transaccion', $request->tipo_transaccion);
        }

        if ($request->filled('bodega_origen_id')) {
            $query->where('bodega_origen_id', $request->bodega_origen_id);
        }

        if ($request->filled('bodega_destino_id')) {
            $query->where('bodega_destino_id', $request->bodega_destino_id);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $kardex = $query->latest()->get()
        ->map(function ($item) {
            if ($item->producto) {
                $tildes = [
                    'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u',
                    'Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U'
                ];
                $item->producto->nombre = str_replace(
                    array_keys($tildes),
                    array_values($tildes),
                    $item->producto->nombre
                );
            }
            return $item;
        });
        //dd($kardex);


        return view('movimientos.index', compact(
            'productos',
            'lotes',
            'sucursales',
            'kardex'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::where('estado', 1)->orderBy('nombre')->get();
        $lotes = LoteProducto:: all();
        $sucursales = Sucursal::all();
        $kardex = Kardex::with([
            'producto',
            'lote',
            'sucursalOrigen',
            'sucursalDestino'
        ])->latest()->get();
        return view('movimientos.create',compact('productos','lotes','sucursales','kardex'));
    }

    public function bulkindex(){
        $productos = Producto::where('estado', 1)->orderBy('nombre')->get();
        $lotes = LoteProducto:: all();
        $sucursales = Sucursal::all();
        $kardex = Kardex::with([
            'producto',
            'lote',
            'sucursalOrigen',
            'sucursalDestino'
        ])->latest()->get();
        return view('movimientos.bulk',compact('productos','lotes','sucursales','kardex'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $tipo = $request->tipo_transaccion;
            $productoId = $request->producto_id;
            $loteId = $request->lote_producto_id;
            $cantidad = intval($request->cantidad);
            $origen = $request->bodega_origen_id;
            $destino = $request->bodega_destino_id;
            $costo = $request->costo;
            $observacion = $request->observacion;

            // =========================
            //  Fallback garantiza lote
            // =========================
            $loteId = $request->lote_producto_id;

            if (!$loteId) {
                $lote = LoteProducto::firstOrCreate(
                    [
                        'producto_id' => $productoId,
                        'codigo_lote' => 'UNICO'
                    ],
                    [
                        'fecha_vencimiento' => now()->addYears(3)
                    ]
                );

                $loteId = $lote->id;
            }

            if ($cantidad <= 0) {
                throw new \Exception('Cantidad inválida');
            }

            // =========================
            //  INGRESO / AJUSTE +
            // =========================
            if ($tipo == 1 || $tipo == 4) {

                $ubicacion = $request->ubicacion_destino ?? 'GENERAL';

                // STOCK LOTE
                $stockLote = DB::table('stock_lote')
                    ->where('lote_producto_id', $loteId)
                    ->where('sucursal_id', $destino)
                    ->where('ubicacion', $ubicacion)
                    ->lockForUpdate()
                    ->first();

                if ($stockLote) {
                    DB::table('stock_lote')
                        ->where('id', $stockLote->id)
                        ->increment('cantidad', $cantidad);
                } else {
                    DB::table('stock_lote')->insert([
                        'lote_producto_id' => $loteId,
                        'sucursal_id' => $destino,
                        'ubicacion' => $ubicacion,
                        'cantidad' => $cantidad,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // STOCK GLOBAL
                DB::table('stocks')
                    ->updateOrInsert(
                        ['producto_id' => $productoId, 'sucursal_id' => $destino],
                        ['cantidad' => DB::raw("cantidad + $cantidad")]
                    );

                // KARDEX
                Kardex::create([
                    'producto_id' => $productoId,
                    'lote_producto_id' => $loteId,
                    'cantidad' => $cantidad,
                    'tipo_transaccion' => $tipo,
                    'bodega_destino_id' => $destino,
                    'costo' => $costo,
                    'observacion' => $observacion,
                    'usuario_id' => auth()->id(),
                ]);
            }

            // =========================
            //  EGRESO / AJUSTE -
            // =========================
            if ($tipo == 2 || $tipo == 5) {

                $ubicacion = $request->ubicacion_origen;

                $stockLote = DB::table('stock_lote')
                    ->where('lote_producto_id', $loteId)
                    ->where('sucursal_id', $origen)
                    ->where('ubicacion', $ubicacion)
                    ->lockForUpdate()
                    ->first();

                if (!$stockLote || $stockLote->cantidad < $cantidad) {
                    throw new \Exception('Stock insuficiente en ubicación origen');
                }

                // DESCONTAR LOTE
                DB::table('stock_lote')
                    ->where('id', $stockLote->id)
                    ->decrement('cantidad', $cantidad);

                // STOCK GLOBAL
                DB::table('stocks')
                    ->where('producto_id', $productoId)
                    ->where('sucursal_id', $origen)
                    ->decrement('cantidad', $cantidad);

                // KARDEX
                Kardex::create([
                    'producto_id' => $productoId,
                    'lote_producto_id' => $loteId,
                    'cantidad' => $cantidad,
                    'tipo_transaccion' => $tipo,
                    'bodega_origen_id' => $origen,
                    'costo' => $costo,
                    'observacion' => $observacion,
                    'usuario_id' => auth()->id(),
                ]);
            }

            // =========================
            //  TRANSFERENCIA
            // =========================
            if ($tipo == 3) {

            // 1. REGISTRO PRINCIPAL (TRANSFERENCIA)
            DB::table('kardex')->insert([
                'producto_id' => $request->producto_id,
                'lote_producto_id' => $request->lote_producto_id,
                'cantidad' => $request->cantidad,
                'tipo_transaccion' => 3,
                'bodega_origen_id' => $request->bodega_origen_id,
                'bodega_destino_id' => $request->bodega_destino_id,
                'costo' => $request->costo,
                'observacion' => $request->observacion,
                'usuario_id' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ============================
            // 2. EGRESO (ORIGEN)
            // ============================

            DB::table('kardex')->insert([
                'producto_id' => $request->producto_id,
                'lote_producto_id' => $request->lote_producto_id,
                'cantidad' => $request->cantidad,
                'tipo_transaccion' => 2,
                'bodega_origen_id' => $request->bodega_origen_id,
                'costo' => $request->costo,
                'observacion' => 'Salida por transferencia',
                'usuario_id' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ↓↓↓ STOCK ORIGEN ↓↓↓

            DB::table('stocks')
                ->where('producto_id', $request->producto_id)
                ->where('sucursal_id', $request->bodega_origen_id)
                ->decrement('cantidad', $request->cantidad);

            DB::table('stock_lote')
                ->where('lote_producto_id', $request->lote_producto_id)
                ->where('sucursal_id', $request->bodega_origen_id)
                ->where('ubicacion', $request->ubicacion_origen ?? 'GENERAL')
                ->decrement('cantidad', $request->cantidad);

            // ============================
            // 3. INGRESO (DESTINO)
            // ============================

            DB::table('kardex')->insert([
                'producto_id' => $request->producto_id,
                'lote_producto_id' => $request->lote_producto_id,
                'cantidad' => $request->cantidad,
                'tipo_transaccion' => 1,
                'bodega_destino_id' => $request->bodega_destino_id,
                'costo' => $request->costo,
                'observacion' => 'Ingreso por transferencia',
                'usuario_id' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ↓↓↓ STOCK DESTINO ↓↓↓

            $stockDestino = DB::table('stocks')
                ->where('producto_id', $request->producto_id)
                ->where('sucursal_id', $request->bodega_destino_id)
                ->first();

            if ($stockDestino) {
                DB::table('stocks')
                    ->where('id', $stockDestino->id)
                    ->increment('cantidad', $request->cantidad);
            } else {
                DB::table('stocks')->insert([
                    'producto_id' => $request->producto_id,
                    'sucursal_id' => $request->bodega_destino_id,
                    'cantidad' => $request->cantidad,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $ubicacionDestino = $request->ubicacion_destino ?? 'GENERAL';

            $stockLoteDestino = DB::table('stock_lote')
                ->where('lote_producto_id', $request->lote_producto_id)
                ->where('sucursal_id', $request->bodega_destino_id)
                ->where('ubicacion', $ubicacionDestino)
                ->first();

            if ($stockLoteDestino) {
                DB::table('stock_lote')
                    ->where('id', $stockLoteDestino->id)
                    ->increment('cantidad', $request->cantidad);
            } else {
                DB::table('stock_lote')->insert([
                    'lote_producto_id' => $request->lote_producto_id,
                    'sucursal_id' => $request->bodega_destino_id,
                    'ubicacion' => $ubicacionDestino,
                    'cantidad' => $request->cantidad,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('movimientos.index')->with('success', 'Movimiento registrado correctamente');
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
        //
    }

    public function lotesPorProducto($productoId)
    {
        $lotes = LoteProducto::where('producto_id', $productoId)
            ->where('codigo_lote', 'UNICO')
            ->first();

        if (!$lotes) {
            $lote = LoteProducto::create([
                'producto_id' => $productoId,
                'codigo_lote' => 'UNICO',
                'fecha_vencimiento' => now()->addYears(3),
                'compra_producto_id' => null,
                'cantidad' => 0
            ]);

            return response()->json([$lote]);
        }

        return response()->json($lotes);
    }

    public function guardarUbicacionesReferenciales(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'ubicaciones' => 'required|string'
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        /*
        |--------------------------------------------------------------------------
        | Ubicaciones actuales
        |--------------------------------------------------------------------------
        */
        $actuales = [];

        if (!empty($producto->ubicacion)) {

            $actuales = explode(
                ',',
                $producto->ubicacion
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ubicaciones nuevas
        |--------------------------------------------------------------------------
        */
        $nuevas = explode(',', $request->ubicaciones);

        /*
        |--------------------------------------------------------------------------
        | Fusionar + limpiar
        |--------------------------------------------------------------------------
        */
        $final = collect(
            array_merge($actuales, $nuevas)
        )
        ->map(fn ($v) => trim($v))
        ->filter()
        ->unique()
        ->sort()
        ->values()
        ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Guardar
        |--------------------------------------------------------------------------
        */
        $producto->update([
            'ubicacion' => implode(',', $final)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ubicaciones referenciales actualizadas'
        ]);
    }
    
    public function productoMovimientoInfo(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo_transaccion' => 'required|integer',
            'origen_id' => 'nullable',
            'destino_id' => 'nullable',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        /*
        |--------------------------------------------------------------------------
        | UBICACIONES DISPONIBLES (ORIGEN)
        |--------------------------------------------------------------------------
        */

        $ubicaciones = collect();

        $stockTotal = 0;

        if (in_array($request->tipo_transaccion, [2,3,5])) {

            $ubicaciones = DB::table('stock_lote as sl')
                ->join('lote_productos as lp','lp.id','=','sl.lote_producto_id')
                ->where('lp.producto_id',$request->producto_id)
                ->where('sl.sucursal_id',$request->origen_id)
                ->where('sl.cantidad','>',0)

                ->select(
                    'sl.ubicacion',
                    DB::raw('SUM(sl.cantidad) as stock')
                )

                ->groupBy('sl.ubicacion')
                ->orderBy('sl.ubicacion')
                ->get();

            $stockTotal = $ubicaciones->sum('stock');
        }

        //dd($request->producto_id, $request->origen_id, $ubicaciones);

        /*
        |--------------------------------------------------------------------------
        | UBICACIONES REFERENCIALES
        |--------------------------------------------------------------------------
        */

        $referenciales = collect();

        if (!empty($producto->ubicacion)) {

            $referenciales = collect(

                explode(',', $producto->ubicacion)

            )

            ->map(fn($u) => trim($u))

            ->filter()

            ->values();

        }

        // $referenciales = [];

        // if(!empty($producto->ubicacion)){

        //     $referenciales = collect(

        //         explode(',', $producto->ubicacion)

        //     )

        //     ->map(fn($u)=>trim($u))

        //     ->filter()

        //     ->values();

        // }


        /*
        |--------------------------------------------------------------------------
        | FILTRAR SEGÚN DESTINO
        |--------------------------------------------------------------------------
        */

        if($request->destino_id){

            $destino = Sucursal::find($request->destino_id);

            if($destino){

                $destino = explode(" ",$destino->sucursal);

                $prefijo = strtoupper(substr($destino[1],0,1));

                $referenciales = $referenciales

                    ->filter(function($u) use($prefijo){

                        return str_starts_with(
                            strtoupper($u),
                            $prefijo
                        );

                    })

                    ->values();
            }
        }

        return response()->json([

            'mostrar_origen' => in_array(
                $request->tipo_transaccion,
                [2,3,5]
            ),

            'stock_total'=>$stockTotal,

            'ubicaciones'=>$ubicaciones,

            'referenciales'=>$referenciales

        ]);

    }

    public function storeBulk(Request $request)
    {
        try {

            DB::beginTransaction();

            $total = count($request->array_producto);

            for ($i = 0; $i < $total; $i++) {

                $tipo = $request->array_tipo[$i];

                $productoId = $request->array_producto[$i];

                $cantidad = (int) $request->array_cantidad[$i];

                $origen = $request->array_origen[$i] ?: null;

                $destino = $request->array_destino[$i] ?: null;

                $ubicacionOrigen = $request->array_ubicacion_origen[$i] ?: null;

                $ubicacionDestino = $request->array_ubicacion_destino[$i] ?: null;

                $observacion = $request->array_observacion[$i] ?? null;

                if ($cantidad <= 0) {
                    throw new \Exception("Cantidad inválida.");
                }

                /*
                |--------------------------------------------------------------------------
                | LOTE ÚNICO
                |--------------------------------------------------------------------------
                */

                $lote = LoteProducto::firstOrCreate(
                    [
                        'producto_id' => $productoId,
                        'codigo_lote' => 'UNICO'
                    ],
                    [
                        'fecha_vencimiento' => now()->addYears(3),
                        'compra_producto_id' => null,
                        'cantidad'            => 0
                    ]
                );

                $loteId = $lote->id;

                /*
                |--------------------------------------------------------------------------
                | INGRESO / AJUSTE +
                |--------------------------------------------------------------------------
                */

                if (in_array($tipo, [1,4])) {

                    $stock = DB::table('stock_lote')
                        ->where('lote_producto_id',$loteId)
                        ->where('sucursal_id',$destino)
                        ->where('ubicacion',$ubicacionDestino)
                        ->lockForUpdate()
                        ->first();

                    if($stock){

                        DB::table('stock_lote')
                            ->where('id',$stock->id)
                            ->increment('cantidad',$cantidad);

                    }else{

                        DB::table('stock_lote')->insert([

                            'lote_producto_id'=>$loteId,
                            'sucursal_id'=>$destino,
                            'ubicacion'=>$ubicacionDestino,
                            'cantidad'=>$cantidad,
                            'created_at'=>now(),
                            'updated_at'=>now()

                        ]);

                    }

                    $stockGlobal = DB::table('stocks')
                        ->where('producto_id',$productoId)
                        ->where('sucursal_id',$destino)
                        ->first();

                    if($stockGlobal){

                        DB::table('stocks')
                            ->where('id',$stockGlobal->id)
                            ->increment('cantidad',$cantidad);

                    }else{

                        DB::table('stocks')->insert([

                            'producto_id'=>$productoId,
                            'sucursal_id'=>$destino,
                            'cantidad'=>$cantidad,
                            'created_at'=>now(),
                            'updated_at'=>now()

                        ]);

                    }

                    Kardex::create([

                        'producto_id'=>$productoId,
                        'lote_producto_id'=>$loteId,
                        'cantidad'=>$cantidad,
                        'tipo_transaccion'=>$tipo,
                        'bodega_destino_id'=>$destino,
                        'observacion'=>$observacion,
                        'usuario_id'=>auth()->id()

                    ]);

                }

                /*
                |--------------------------------------------------------------------------
                | EGRESO / AJUSTE -
                |--------------------------------------------------------------------------
                */

                if(in_array($tipo,[2,5])){

                    if($ubicacionOrigen == 'AUTO'){

                        $this->procesarSalidaAutomatica(

                            $productoId,

                            $loteId,

                            $origen,

                            $cantidad,

                            $tipo,

                            $observacion

                        );

                        continue;

                    }

                    $stock = DB::table('stock_lote')
                        ->where('lote_producto_id',$loteId)
                        ->where('sucursal_id',$origen)
                        ->where('ubicacion',$ubicacionOrigen)
                        ->lockForUpdate()
                        ->first();

                    if(!$stock){

                        throw new \Exception(
                            'No existe stock.'
                        );

                    }

                    if($stock->cantidad < $cantidad){

                        throw new \Exception(
                            'Stock insuficiente.'
                        );

                    }

                    DB::table('stock_lote')
                        ->where('id',$stock->id)
                        ->decrement('cantidad',$cantidad);

                    DB::table('stocks')
                        ->where('producto_id',$productoId)
                        ->where('sucursal_id',$origen)
                        ->decrement('cantidad',$cantidad);

                    Kardex::create([

                        'producto_id'=>$productoId,
                        'lote_producto_id'=>$loteId,
                        'cantidad'=>$cantidad,
                        'tipo_transaccion'=>$tipo,
                        'bodega_origen_id'=>$origen,
                        'observacion'=>$observacion,
                        'usuario_id'=>auth()->id()

                    ]);

                }

                /*
                |--------------------------------------------------------------------------
                | TRANSFERENCIA
                |--------------------------------------------------------------------------
                */

                if($tipo == 3){

                    if($ubicacionOrigen == 'AUTO'){

                        /*
                        |--------------------------------------------------------------------------
                        | Registro principal transferencia
                        |--------------------------------------------------------------------------
                        */

                        Kardex::create([

                            'producto_id'=>$productoId,

                            'lote_producto_id'=>$loteId,

                            'cantidad'=>$cantidad,

                            'tipo_transaccion'=>3,

                            'bodega_origen_id'=>$origen,

                            'bodega_destino_id'=>$destino,

                            'observacion'=>$observacion,

                            'usuario_id'=>auth()->id()

                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Salida automática
                        |--------------------------------------------------------------------------
                        */

                        $this->procesarSalidaAutomatica(

                            $productoId,

                            $loteId,

                            $origen,

                            $cantidad,

                            2,

                            'Salida por transferencia'

                        );

                        /*
                        |--------------------------------------------------------------------------
                        | Ingreso destino
                        |--------------------------------------------------------------------------
                        */

                        $destinoStock = DB::table('stock_lote')
                            ->where('lote_producto_id',$loteId)
                            ->where('sucursal_id',$destino)
                            ->where('ubicacion',$ubicacionDestino)
                            ->first();

                        if($destinoStock){

                            DB::table('stock_lote')
                                ->where('id',$destinoStock->id)
                                ->increment('cantidad',$cantidad);

                        }else{

                            DB::table('stock_lote')->insert([

                                'lote_producto_id'=>$loteId,

                                'sucursal_id'=>$destino,

                                'ubicacion'=>$ubicacionDestino,

                                'cantidad'=>$cantidad,

                                'created_at'=>now(),

                                'updated_at'=>now()

                            ]);

                        }

                        DB::table('stocks')
                            ->updateOrInsert(

                                [
                                    'producto_id'=>$productoId,
                                    'sucursal_id'=>$destino
                                ],

                                [
                                    'cantidad'=>DB::raw("cantidad + $cantidad")
                                ]

                            );

                        Kardex::create([

                            'producto_id'=>$productoId,

                            'lote_producto_id'=>$loteId,

                            'cantidad'=>$cantidad,

                            'tipo_transaccion'=>1,

                            'bodega_destino_id'=>$destino,

                            'observacion'=>'Ingreso por transferencia',

                            'usuario_id'=>auth()->id()

                        ]);

                        continue;

                    }

                    /*
                    * Primera versión:
                    * reutilizamos exactamente la lógica
                    * del store individual.
                    */

                    // Registro principal

                    Kardex::create([

                        'producto_id'=>$productoId,
                        'lote_producto_id'=>$loteId,
                        'cantidad'=>$cantidad,
                        'tipo_transaccion'=>3,
                        'bodega_origen_id'=>$origen,
                        'bodega_destino_id'=>$destino,
                        'observacion'=>$observacion,
                        'usuario_id'=>auth()->id()

                    ]);

                    // Egreso

                    $stock = DB::table('stock_lote')
                        ->where('lote_producto_id',$loteId)
                        ->where('sucursal_id',$origen)
                        ->where('ubicacion',$ubicacionOrigen)
                        ->lockForUpdate()
                        ->first();

                    if(!$stock || $stock->cantidad < $cantidad){

                        throw new \Exception(
                            'Stock insuficiente.'
                        );

                    }

                    DB::table('stock_lote')
                        ->where('id',$stock->id)
                        ->decrement('cantidad',$cantidad);

                    DB::table('stocks')
                        ->where('producto_id',$productoId)
                        ->where('sucursal_id',$origen)
                        ->decrement('cantidad',$cantidad);

                    Kardex::create([

                        'producto_id'=>$productoId,
                        'lote_producto_id'=>$loteId,
                        'cantidad'=>$cantidad,
                        'tipo_transaccion'=>2,
                        'bodega_origen_id'=>$origen,
                        'observacion'=>'Salida por transferencia',
                        'usuario_id'=>auth()->id()

                    ]);

                    // Ingreso

                    $destinoStock = DB::table('stock_lote')
                        ->where('lote_producto_id',$loteId)
                        ->where('sucursal_id',$destino)
                        ->where('ubicacion',$ubicacionDestino)
                        ->first();

                    if($destinoStock){

                        DB::table('stock_lote')
                            ->where('id',$destinoStock->id)
                            ->increment('cantidad',$cantidad);

                    }else{

                        DB::table('stock_lote')->insert([

                            'lote_producto_id'=>$loteId,
                            'sucursal_id'=>$destino,
                            'ubicacion'=>$ubicacionDestino,
                            'cantidad'=>$cantidad,
                            'created_at'=>now(),
                            'updated_at'=>now()

                        ]);

                    }

                    DB::table('stocks')
                        ->updateOrInsert(

                            [
                                'producto_id'=>$productoId,
                                'sucursal_id'=>$destino
                            ],

                            [
                                'cantidad'=>DB::raw("cantidad + $cantidad")
                            ]

                        );

                    Kardex::create([

                        'producto_id'=>$productoId,
                        'lote_producto_id'=>$loteId,
                        'cantidad'=>$cantidad,
                        'tipo_transaccion'=>1,
                        'bodega_destino_id'=>$destino,
                        'observacion'=>'Ingreso por transferencia',
                        'usuario_id'=>auth()->id()

                    ]);

                }

            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error',$e->getMessage());

        }

        return redirect()
            ->route('movimientos.bulk')
            ->with('success','Movimientos procesados correctamente.');

    }

    private function procesarSalidaAutomatica(
        $productoId,
        $loteId,
        $sucursalOrigen,
        $cantidadSolicitada,
        $tipoTransaccion,
        $observacion = null
    )
    {
        $cantidadPendiente = $cantidadSolicitada;

        /*
        |--------------------------------------------------------------------------
        | Buscar ubicaciones con stock
        |--------------------------------------------------------------------------
        */

        $ubicaciones = DB::table('stock_lote')
            ->where('lote_producto_id', $loteId)
            ->where('sucursal_id', $sucursalOrigen)
            ->where('cantidad', '>', 0)
            ->orderBy('id')      // luego podremos cambiar por FEFO
            ->lockForUpdate()
            ->get();

        if($ubicaciones->sum('cantidad') < $cantidadSolicitada){

            throw new \Exception(
                'Stock insuficiente para realizar la salida automática.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Consumir stock ubicación por ubicación
        |--------------------------------------------------------------------------
        */

        foreach($ubicaciones as $stock){

            if($cantidadPendiente <= 0){
                break;
            }

            $salida = min(
                $cantidadPendiente,
                $stock->cantidad
            );

            /*
            |--------------------------------------------------------------------------
            | Descontar stock_lote
            |--------------------------------------------------------------------------
            */

            DB::table('stock_lote')
                ->where('id',$stock->id)
                ->decrement('cantidad',$salida);

            /*
            |--------------------------------------------------------------------------
            | Kardex (egreso o ajuste -)
            |--------------------------------------------------------------------------
            */

            Kardex::create([

                'producto_id'=>$productoId,

                'lote_producto_id'=>$loteId,

                'cantidad'=>$salida,

                'tipo_transaccion'=>$tipoTransaccion,

                'bodega_origen_id'=>$sucursalOrigen,

                'observacion'=>$observacion,

                'usuario_id'=>auth()->id()

            ]);

            $cantidadPendiente -= $salida;

        }

        /*
        |--------------------------------------------------------------------------
        | Stock global
        |--------------------------------------------------------------------------
        */

        DB::table('stocks')
            ->where('producto_id',$productoId)
            ->where('sucursal_id',$sucursalOrigen)
            ->decrement('cantidad',$cantidadSolicitada);

    }


    public function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }
}
