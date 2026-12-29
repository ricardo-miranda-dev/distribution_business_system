<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCotizacionRequest;
use App\Models\Cliente;
use App\Models\ClienteCategoria;
use App\Models\Comprobante;
use App\Models\Cotizacion;
use App\Models\Documento;
use App\Models\Producto;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    protected $pdfService;
    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
       
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cotizaciones = Cotizacion::with('comprobante','cliente.persona','user')
                ->latest()->get()
                ->map(function ($item) {
                    $item->cliente->persona->razon_social = $this->limpiarTildes($item->cliente->persona->razon_social);
                    return $item;
                });
        return view('cotizacion.index', compact('cotizaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();

        // =========================
        // SUCURSALES
        // =========================
        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $otrasSucursales = $sucursales->where('pivot.es_default', false);

        $sucursalesIds = $sucursales->pluck('id');

        // =========================
        // PRODUCTOS ACTIVOS 
        // =========================
        $productos = Producto::where('estado', 1)
            ->select('id', 'codigo', 'nombre')
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        // =========================
        // CLIENTES (OPTIMIZADO)
        // =========================
        $clientes = Cliente::join('personas as per', 'per.id', '=', 'clientes.persona_id')
            ->where('per.estado', 1)
            ->select(
                'clientes.id',
                'per.razon_social'
            )
            ->orderBy('per.razon_social')
            ->get()
            ->map(function ($item) {
                $item->razon_social = $this->limpiarTildes($item->razon_social);
                return $item;
            });

        // =========================
        // COMPROBANTES
        // =========================
        $comprobantes = Comprobante::select('id', 'tipo_comprobante')
            ->where('esquema','COT')
            ->get();

        // =========================
        // SECUENCIAL
        // =========================
        $ultimaCotizacion = Cotizacion::orderBy('id', 'desc')->first();
        $nuevoNumero = $ultimaCotizacion 
            ? ((int)$ultimaCotizacion->numero_comprobante + 1) 
            : 1;

        $secuencial = str_pad($nuevoNumero, 9, '0', STR_PAD_LEFT);

        $documentos = Documento::all();        
        $categorias = ClienteCategoria::where('estado',1)->get();

        return view('cotizacion.create', compact(
            'productos',
            'clientes',
            'comprobantes',
            'otrasSucursales',
            'defaultSucursal',
            'secuencial',
            'documentos',
            'categorias'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCotizacionRequest $request)
    {
        try {
            DB::beginTransaction();            

            // =========================
            // CREAR COT
            // =========================
            $cotizacion = Cotizacion::create($request->validated());

            $arrayProducto_id = $request->get('arrayidproducto');
            $arrayCantidad = $request->get('arraycantidad');
            $arrayPrecioVenta = $request->get('arrayprecioventa');
            $arrayDescuento = $request->get('arraydescuento');
            $arrayLoteId = $request->get('arrayidlote'); 

            $sizeArray = count($arrayProducto_id);
            if (!$arrayProducto_id || !$arrayCantidad || !$arrayPrecioVenta || !$arrayLoteId) {
                throw new \Exception("Arrays incompletos en la cotización");
            }

            for ($i = 0; $i < $sizeArray; $i++) {

                if (
                    !isset($arrayProducto_id[$i]) ||
                    !isset($arrayCantidad[$i]) ||
                    !isset($arrayPrecioVenta[$i]) ||
                    !isset($arrayLoteId[$i])
                ) {
                    throw new \Exception("Error de integridad en arrays de productos");
                }

                $cotizacion->productos()->attach($arrayProducto_id[$i], [
                    'lote_producto_id' => $arrayLoteId[$i],
                    'cantidad' => $arrayCantidad[$i],
                    'precio_venta' => $arrayPrecioVenta[$i],
                    'descuento' => $arrayDescuento[$i] ?? 0
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | RECALCULAR TOTALES DE CABECERA
            |--------------------------------------------------------------------------
            */
            $items = DB::table('producto_cotizacion')
                ->where('cotizacion_id', $cotizacion->id)
                ->get();

            $lineasConIva = [];

            foreach ($items as $item) {

                $lineasConIva[] = \App\Support\CalculoIva::subtotalLineaConIva(
                    (float) $item->cantidad,
                    (float) $item->precio_venta,
                    (float) ($item->descuento ?? 0)
                );
            }

            $totales = \App\Support\CalculoIva::totalesDesdeLineasConIva($lineasConIva);

            $cotizacion->update([
                'impuesto' => $totales['iva'],
                'total' => $totales['total'],
            ]);

            DB::commit();

        
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('cotizaciones.index')
            ->with('success', 'Cotización registrada exitosamente')
            ->with('cot_pdf_id', $cotizacion->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cotizacion $cotizacione)
    {
        return view('cotizacion.show', compact('cotizacione'));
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
        $cotizacion = Cotizacion:: find($id);
        
        if($cotizacion->estado == 1){
            Cotizacion::where('id',$cotizacion->id)
                ->update([
                    'estado' => 0
                ]);
            $message='Cotización eliminada exitosamente';
        }else{
            Cotizacion::where('id',$cotizacion->id)
                ->update([
                    'estado' => 1
                ]);
            $message='Cotización restaurada exitosamente';
        }
        
        return redirect()->route('cotizaciones.index')->with('success',$message);
    }

    public function pdf(Cotizacion $cot)
    {
        $cot->load('sucursal', 'cliente.persona', 'productos', 'comprobante');        
        return $this->pdfService->generarCotizacion($cot);
    }

    public function consolidar(Cotizacion $cotizacion)
    {
        $user = auth()->user();

        // =========================
        // SUCURSALES
        // =========================
        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);
        $otrasSucursales = $sucursales->where('pivot.es_default', false);

        //$sucursalesIds = $sucursales->pluck('id');
        //->whereIn('sl.sucursal_id', $sucursalesIds)
        $sucursalesIds= $defaultSucursal->id;

        // =========================
        // PRODUCTOS CON STOCK REAL
        // =========================
        $productos = DB::table('stock_lote as sl')
            ->join('lote_productos as lp', 'lp.id', '=', 'sl.lote_producto_id')
            ->join('productos as p', 'p.id', '=', 'lp.producto_id')
            ->where('sl.sucursal_id', $sucursalesIds)
            ->where('sl.cantidad', '>', 0)
            ->where('p.estado', 1)
            ->select(
                'p.id',
                'p.codigo',
                'p.nombre'
            )
            ->distinct()
            ->orderBy('p.nombre')
            ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        // =========================
        // CLIENTES (OPTIMIZADO)
        // =========================
        $clientes = Cliente::join('personas as per', 'per.id', '=', 'clientes.persona_id')
            ->where('per.estado', 1)
            ->select(
                'clientes.id',
                'per.razon_social'
            )
            ->orderBy('per.razon_social')
            ->get()
            ->map(function ($item) {
                $item->razon_social = $this->limpiarTildes($item->razon_social);
                return $item;
            });

        // =========================
        // COMPROBANTES
        // =========================
        $comprobantes = Comprobante::select('id', 'tipo_comprobante')
                        ->where('esquema','VEN')
                        ->get();

        $cotizacion->load([
            'cliente.persona',
            'productos',
            'sucursal',            
        ]);

        $cotizacione = DB::table('producto_cotizacion as pcot')                        
                        ->join('lote_productos as lp','lp.id','=','pcot.lote_producto_id')
                        ->join('productos as p','p.id','=','pcot.producto_id')
                        ->where('pcot.cotizacion_id',$cotizacion->id)
                        ->select(
                            'pcot.cantidad',
                            'pcot.precio_venta',
                            'pcot.descuento',
                            'pcot.producto_id',
                            'pcot.lote_producto_id',
                            'lp.codigo_lote',
                            'p.nombre'                           
                            
                        )
                        ->get();
        //dd($cotizacione);

        $documentos = Documento::all();        
        $categorias = ClienteCategoria::where('estado',1)->get();

        return view('cotizacion.consolidar', compact(
                    'cotizacion','cotizacione',
                    'productos',
                    'clientes',
                    'comprobantes',
                    'otrasSucursales',
                    'defaultSucursal',
                    'documentos',
                    'categorias'
                    ));
    }

    // public function editarItem(Request $request)
    // {
    //     try {

    //         DB::beginTransaction();

    //         DB::table('producto_cotizacion')
    //             ->where('cotizacion_id', $request->cotizacion_id)
    //             ->where('producto_id', $request->producto_id)
    //             ->where('lote_producto_id', $request->lote_producto_id)
    //             ->update([
    //                 'cantidad' => $request->cantidad,
    //                 'precio_venta' => $request->precio_venta,
    //                 'descuento' => $request->descuento,
    //                 'updated_at' => now()
    //             ]);

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Item actualizado correctamente'
    //         ]);

    //     } catch (\Exception $e) {

    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ]);
    //     }
    // }
    public function editarItem(Request $request)
    {
        try {
            DB::beginTransaction();

            DB::table('producto_cotizacion')
                ->where('cotizacion_id', $request->cotizacion_id)
                ->where('producto_id', $request->producto_id)
                ->where('lote_producto_id', $request->lote_producto_id)
                ->update([
                    'cantidad'    => $request->cantidad,
                    'precio_venta' => $request->precio_venta,
                    'descuento'   => $request->descuento,
                    'updated_at'  => now()
                ]);

            // RECALCULAR CABECERA — igual que eliminarItem
            $items = DB::table('producto_cotizacion')
                ->where('cotizacion_id', $request->cotizacion_id)
                ->get();

            $lineasConIva = [];
            foreach ($items as $item) {
                $lineasConIva[] = \App\Support\CalculoIva::subtotalLineaConIva(
                    (float) $item->cantidad,
                    (float) $item->precio_venta,
                    (float) ($item->descuento ?? 0)
                );
            }

            $totales = \App\Support\CalculoIva::totalesDesdeLineasConIva($lineasConIva);

            Cotizacion::where('id', $request->cotizacion_id)
                ->update([
                    'impuesto' => $totales['iva'],
                    'total'    => $totales['total'],
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item actualizado correctamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function productosDisponibles()
    {
        $productos = Producto::where('estado', 1)
            ->orderBy('nombre')
            ->get(['id','codigo','nombre'])
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        return response()->json($productos);
    }

    public function adicionarItem(Request $request, $id)
    {
        try {

            $cotizacion = Cotizacion::findOrFail($id);

            DB::table('producto_cotizacion')->insert([

                'cotizacion_id' => $cotizacion->id,
                'producto_id' => $request->producto_id,
                'lote_producto_id' => $request->lote_producto_id,
                'cantidad' => $request->cantidad,
                'precio_venta' => $request->precio_venta,
                'descuento' => $request->descuento ?? 0,
                'created_at' => now(),
                'updated_at' => now(),

            ]);

            // RECALCULAR CABECERA — igual que eliminarItem
            $items = DB::table('producto_cotizacion')
                ->where('cotizacion_id', $cotizacion->id)
                ->get();

            $lineasConIva = [];
            foreach ($items as $item) {
                $lineasConIva[] = \App\Support\CalculoIva::subtotalLineaConIva(
                    (float) $item->cantidad,
                    (float) $item->precio_venta,
                    (float) ($item->descuento ?? 0)
                );
            }

            $totales = \App\Support\CalculoIva::totalesDesdeLineasConIva($lineasConIva);

            Cotizacion::where('id', $cotizacion->id)
                ->update([
                    'impuesto' => $totales['iva'],
                    'total'    => $totales['total'],
                ]);

            return response()->json([
                'success' => true
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function eliminarItem(Request $request)
    {
        DB::table('producto_cotizacion')
            ->where('cotizacion_id', $request->cotizacion_id)
            ->where('producto_id', $request->producto_id)
            ->where('lote_producto_id', $request->lote_producto_id)
            ->delete();

        // RECALCULAR TOTALES
        $items = DB::table('producto_cotizacion')
            ->where('cotizacion_id', $request->cotizacion_id)
            ->get();

        $subtotal = 0;

        $lineasConIva = [];
        foreach ($items as $item) {
            $lineasConIva[] = \App\Support\CalculoIva::subtotalLineaConIva(
                (float) $item->cantidad,
                (float) $item->precio_venta,
                (float) ($item->descuento ?? 0)
            );
        }

        $totales = \App\Support\CalculoIva::totalesDesdeLineasConIva($lineasConIva);
        $iva = $totales['iva'];
        $total = $totales['total'];

        Cotizacion::where('id', $request->cotizacion_id)
            ->update([
                'impuesto' => $iva,
                'total' => $total
            ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function cambiarCliente(Request $request, Cotizacion $cotizacion)
    {
        try {

            $request->validate([
                'cliente_id' => 'required|exists:clientes,id'
            ]);

            $cotizacion->update([
                'cliente_id' => $request->cliente_id
            ]);

            return response()->json([
                'success' => true
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }

}
