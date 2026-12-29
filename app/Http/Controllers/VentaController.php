<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Comprobante;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreVentaRequest;
use App\Models\ClienteCategoria;
use App\Models\Cotizacion;
use App\Models\Documento;
use App\Services\CajaService;
use App\Models\Secuencia;
use App\Models\User;
use App\Models\ComprobanteElectronico;
use App\Services\FactElectSri\FacturacionElectronicaService;
use Exception;
use App\Services\PdfService;
use App\Services\FacturacionService;
use Illuminate\Support\Facades\Log;
use App\Exports\VentasExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Reportes\RentabilidadProductoService;
use App\Exports\RentabilidadProductoExport;
use App\Services\Reportes\VentasPorProductoService;
use App\Exports\VentasPorProductoExport;
use App\Services\Reportes\ValorInventarioService;
use App\Exports\ValorInventarioExport;
use App\Models\VentaItemBorrador;

class VentaController extends Controller
{
    protected $pdfService;
    protected $facturacionService;
    protected $cajaService;

    public function __construct(PdfService $pdfService, FacturacionService $facturacionService, CajaService $cajaService, protected RentabilidadProductoService $rentabilidadService, protected VentasPorProductoService $ventasPorProductoService,protected ValorInventarioService $valorInventarioService)
    {
        $this->pdfService = $pdfService;
        $this->facturacionService = $facturacionService;
        $this->cajaService = $cajaService;

        $this->middleware('permission:ver-venta|crear-venta|editar-venta|eliminar-venta',['only'=>['index']]);
        $this->middleware('permission:crear-venta',['only'=>['create','store']]);
        $this->middleware('permission:mostrar-venta',['only'=>['edit','update']]);
        $this->middleware('permission:eliminar-venta',['only'=>['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ventas = Venta::with('comprobante','cliente.persona','user')
                ->where('estado',1)
                ->latest()->get()
                ->map(function ($item) {
                    $item->cliente->persona->razon_social = $this->limpiarTildes($item->cliente->persona->razon_social);
                    return $item;
                });
        return view('venta.index', compact('ventas'));
    }

    public function indexfv()
    {
        $ventas = Venta::with('comprobante','cliente.persona','user')
                ->where('estado',1)
                ->latest()->get()
                ->map(function ($item) {
                    $item->cliente->persona->razon_social = $this->limpiarTildes($item->cliente->persona->razon_social);
                    return $item;
                });
        return view('venta.indexfv', compact('ventas'));
    }

    public function indexrv()
    {
        $ventas = Venta::with('comprobante','cliente.persona','user')
                ->where('estado',1)
                ->latest()->get()
                ->map(function ($item) {
                    $item->cliente->persona->razon_social = $this->limpiarTildes($item->cliente->persona->razon_social);
                    return $item;
                });
        return view('venta.indexrv', compact('ventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = User::findOrFail(auth()->id());

        // =========================
        // SUCURSALES
        // =========================
        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere('pivot.es_default', true);

        // =========================
        // SECUENCIAL
        // =========================
        $numeroComprobante = 1;

        if ($defaultSucursal) {

            $secuencia = Secuencia::where('sucursal_id', $defaultSucursal->id)
                ->first();

            if ($secuencia) {
                $numeroComprobante = $secuencia->factura + 1;
            }
        }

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
            ->map(function ($cliente) {
                $cliente->razon_social = $this->limpiarTildes($cliente->razon_social);
                return $cliente;
            });

        // =========================
        // COMPROBANTES
        // =========================
        $comprobantes = Comprobante::select('id', 'tipo_comprobante')
                        ->where('esquema','VEN')
                        ->get();

        $documentos = Documento::all();        
        $categorias = ClienteCategoria::where('estado',1)->get();

        return view('venta.create', compact(
            'productos',
            'clientes',
            'comprobantes',
            'otrasSucursales',
            'defaultSucursal',
            'documentos',
            'categorias',
            'numeroComprobante'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVentaRequest $request)
    {
        // =========================
        // Items ACTIVOS del borrador (pendientes y error)
        // =========================
        $borradorItems = VentaItemBorrador::where('user_id', auth()->id())
            ->activos()
            ->get();
        try {
            DB::beginTransaction();

            DB::table('stock_lote')
                ->where('cantidad', '<=', 0)
                ->delete();

                /* dd(
                    $request->comprobante_id,
                    gettype($request->comprobante_id)
                ); */
            
            // =========================
            // ACTUALIZAR SECUENCIAL
            // =========================
            $secuencia = Secuencia::where('sucursal_id', $request->sucursal_id)
                ->lockForUpdate()
                ->first();

            if (!$secuencia) {

                throw new \Exception('No existe secuencia configurada para esta sucursal');
            }

            //$secuencia->increment('factura');
            $campoSecuencia = match ((int)$request->comprobante_id) {
                1 => 'factura',
                4 => 'recibo_cobro',
                default => throw new \Exception('Tipo de comprobante no configurado')
            };
            /* dd(
                $request->comprobante_id,
                (int)$request->comprobante_id,
                $campoSecuencia
            ); */

            $numero = $secuencia->$campoSecuencia + 1;

            DB::table('secuencias')
                ->where('id', $secuencia->id)
                ->increment($campoSecuencia);

            $data = $request->validated();
            $data['numero_comprobante'] =
                str_pad($numero, 9, '0', STR_PAD_LEFT);


            // =========================
            // CREAR VENTA
            // =========================
            $venta = Venta::create($data);

            

            $arrayProducto_id = $request->get('arrayidproducto');
            $arrayCantidad = $request->get('arraycantidad');
            $arrayPrecioVenta = $request->get('arrayprecioventa');
            $arrayDescuento = $request->get('arraydescuento');
            $arrayLoteId = $request->get('arrayidlote'); // 👈 NUEVO

            $sizeArray = count($arrayProducto_id);

            for ($i = 0; $i < $sizeArray; $i++) {

                // =========================
                // DETALLE VENTA
                // =========================
                $venta->productos()->attach($arrayProducto_id[$i], [
                    'lote_producto_id' => $arrayLoteId[$i],
                    'cantidad' => $arrayCantidad[$i],
                    'precio_venta' => $arrayPrecioVenta[$i],
                    'descuento' => $arrayDescuento[$i]
                ]);

                $productoId = $arrayProducto_id[$i];
                $cantidad = intval($arrayCantidad[$i]);
                $loteId = $arrayLoteId[$i];

                // =========================
                // STOCK LOTE (CRÍTICO)
                // =========================
                $stockLotes = DB::table('stock_lote')
                    ->where('lote_producto_id', $loteId)
                    ->where('sucursal_id', $request->sucursal_id)
                    ->where('cantidad', '>', 0)
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                $stockTotalLote = (int) $stockLotes->sum('cantidad');

                if ($stockTotalLote < $cantidad) {
                    throw new \Exception("Stock insuficiente en lote");
                }

                $restante = $cantidad;

                foreach ($stockLotes as $sl) {
                    if ($restante <= 0) {
                        break;
                    }

                    $disponible = (int) $sl->cantidad;
                    if ($disponible <= 0) {
                        continue;
                    }

                    $toma = min($disponible, $restante);
                    $nuevo = $disponible - $toma;

                    if ($nuevo <= 0) {
                        DB::table('stock_lote')
                            ->where('id', $sl->id)
                            ->delete();
                    } else {
                        DB::table('stock_lote')
                            ->where('id', $sl->id)
                            ->update([
                                'cantidad' => $nuevo
                            ]);
                    }

                    $restante -= $toma;
                }

                DB::table('stock_lote')
                    ->where('cantidad', '<=', 0)
                    ->delete();

                // =========================
                // STOCK GENERAL (tabla stocks)
                // =========================
                $stock = DB::table('stocks')
                    ->where('producto_id', $productoId)
                    ->where('sucursal_id', $request->sucursal_id)
                    ->first();

                if ($stock) {
                    DB::table('stocks')
                        ->where('id', $stock->id)
                        ->update([
                            'cantidad' => $stock->cantidad - $cantidad
                        ]);
                }

                // =========================
                // PRODUCTO 
                // =========================
                /* $producto = Producto::find($productoId);

                DB::table('productos')
                    ->where('id', $productoId)
                    ->update([
                        'stock' => $producto->stock - $cantidad
                    ]); */
                // =========================
                // PRODUCTO STOCK GLOBAL
                // =========================
                $nuevoStockGlobal = DB::table('stocks')
                    ->where('producto_id', $productoId)
                    ->sum('cantidad');

                DB::table('productos')
                    ->where('id', $productoId)
                    ->update([
                        'stock' => $nuevoStockGlobal
                    ]);

                // =========================
                // KARDEX (MOVIMIENTO)
                // =========================
                DB::table('kardex')->insert([
                    'producto_id' => $productoId,
                    'lote_producto_id' => $loteId,
                    'cantidad' => $cantidad,
                    'tipo_transaccion' => 2, // egreso

                    'bodega_origen_id' => $request->sucursal_id, // Sucursal
                    'bodega_destino_id' => null,

                    'costo' => DB::table('lote_productos')
                        ->where('id', $loteId)
                        ->value('costo') ?? null,

                    'observacion' => 'Salida por Venta #' . $numero,

                    'referencia_tipo' => 'venta',
                    'referencia_id' => $venta->id,

                    'usuario_id' => auth()->id(),

                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            if ($request->filled('cotizacion_id')) {
                Cotizacion::where('id', $request->cotizacion_id)
                    ->update(['estado' => 2]);
            }

            DB::commit();

            // =========================
            // MARCAR ITEMS COMO PROCESADOS
            // =========================
            try {
                VentaItemBorrador::whereIn('id', $borradorItems->pluck('id'))
                    ->update([
                        'estado'        => VentaItemBorrador::ESTADO_PROCESADO,
                        'error_detalle' => null,
                    ]);
            } catch (\Throwable $e) {
                \Log::warning('No se pudo marcar items de borrador como procesados', [
                    'user_id' => auth()->id(),
                    'ids'     => $borradorItems->pluck('id'),
                    'error'   => $e->getMessage(),
                ]);
            }

            // =========================
            // MOVIMIENTO EN CAJA
            // =========================
            try {

                $formaPago = match($request->forma_pago) {
                    '1' => 'EFECTIVO',
                    '2' => 'TRANSFERENCIA',
                    '3' => 'TARJETA',
                    default => 'EFECTIVO'
                };

                $totalVenta = $venta->total;

                $this->cajaService->registrarMovimiento(
                    $request->sucursal_id,
                    'INGRESO',
                    $formaPago,
                    $totalVenta,
                    'VENTA #' . $venta->id
                );

            } catch (\Exception $e) {
                report($e);

            }
            
            // =========================
            // FACTURACIÓN ELECTRÓNICA (NUEVO FLUJO SRI)
            // =========================
            try {
                $venta->load(['sucursal', 'cliente.persona', 'productos', 'comprobante']);

                $tipoComprobante = strtolower($venta->comprobante->tipo_comprobante ?? '');

                if ($tipoComprobante === 'factura') {
                    // Disparamos el flujo SRI. El servicio maneja internamente
                    // generar -> firmar -> enviar -> encolar autorización.
                    // No lanzamos excepciones al usuario: el cron retomará los pendientes.
                    FacturacionElectronicaService::make()->emitir($venta);
                }

            } catch (\Throwable $e) {
                // Este catch SOLO captura errores del orquestador (ej: firma inválida,
                // sucursal sin p12, etc.). La venta ya está creada y no se revierte.
                Log::error('VENTA - ERROR AL DISPARAR FACTURACIÓN ELECTRÓNICA', [
                    'venta_id'              => $venta->id,
                    'numero_comprobante'    => $venta->numero_comprobante,
                    'comprobante_id'        => $request->comprobante_id,
                    'sucursal_id'           => $request->sucursal_id,
                    'cliente_id'            => $venta->cliente_id,
                    'mensaje'               => $e->getMessage(),
                    'archivo'               => $e->getFile(),
                    'linea'                 => $e->getLine(),
                ]);

                // Marcamos la venta con error para que el botón "Facturar" aparezca en el index
                $venta->update([
                    'estado_api' => 'ERROR',
                    'error_api'  => $e->getMessage(),
                ]);

                report($e);
            }

            // =========================
            // FACTURACIÓN ELECTRÓNICA (FUERA DE TRANSACCIÓN)
            // =========================
            /*try {

                $venta->load(['sucursal', 'cliente.persona', 'productos', 'comprobante']);

                // detectar tipo comprobante
                $tipoComprobante = strtolower($venta->comprobante->tipo_comprobante);

                if ($tipoComprobante === 'factura') {

                    if (!$venta->sucursal || !$venta->sucursal->azur_api_key) {
                    } else {

                        //$facturacionService = new FacturacionService();

                        $response = $this->facturacionService->emitirFactura($venta);
                        //dd($response, gettype($response));
                        if (($response['creado'] ?? false) === true) {

                            $venta->update([
                                'clave_acceso' => $response['claveacceso'],
                                'estado_api' => 'ENVIADO',
                                'error_api' => null
                            ]);

                            return redirect()->route('ventas.index')
                                ->with('success', 'Invoice sent successfully')
                                ->with('venta_pdf_id', $venta->id);

                        } else {

                            $errorMsg = $response['errors'][0] ?? 'Unknown error';

                            $venta->update([
                                'estado_api' => 'ERROR',
                                'error_api' => $errorMsg
                            ]);

                            return redirect()->route('ventas.index')
                                ->with('error', $errorMsg)
                                ->with('venta_pdf_id', $venta->id);
                        }
                    }
                }

            } catch (\Exception $e) {

                $venta->update([
                    'estado_api' => 'ERROR',
                    'error_api' => $e->getMessage()
                ]);

                report($e);
            }*/


        } catch (\Exception $e) {
            DB::rollBack();
            // =========================
            // MARCAR ITEMS COMO ERROR
            // =========================
            try {
                VentaItemBorrador::whereIn('id', $borradorItems->pluck('id'))
                    ->update([
                        'estado'        => VentaItemBorrador::ESTADO_ERROR,
                        'error_detalle' => $e->getMessage(),
                    ]);
            } catch (\Throwable $e2) {
                \Log::warning('No se pudo marcar items de borrador como error', [
                    'user_id' => auth()->id(),
                    'ids'     => $borradorItems->pluck('id'),
                    'error'   => $e2->getMessage(),
                ]);
            }
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('ventas.index')
            ->with('success', 'Venta registrada exitosamente')
          
            ->with('venta_pdfA4_id', $venta->id);

              // ->with('venta_pdf_id', $venta->id)
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        return view('venta.show', compact('venta'));
    }


    /**
     * Get stock and price.
     */
    public function getProductoInfo($id, Request $request)
    {
        $sucursalId = $request->sucursal_id;

        // STOCK
        $stock = DB::table('stocks')
            ->where('producto_id', $id)
            ->where('sucursal_id', $sucursalId)
            ->sum('cantidad');

        // PRECIO (último activo)
        $precio = DB::table('precio_productos')
            ->where('producto_id', $id)
            ->where('activo', 1)
            ->orderByDesc('id')
            ->first();

        return response()->json([
            'stock' => $stock,
            'precio' => $precio->pvp ?? 0,
            'p2' => $precio->p2 ?? 0,
            'p3' => $precio->p3 ?? 0
        ]);
    }

    /**
     * Show lots FEFO.
     */
    public function getLotes($productoId, Request $request)
    {
        $sucursalId = $request->sucursal_id;

        $lotes = DB::table('stock_lote as sl')
            ->join('lote_productos as lp', 'lp.id', '=', 'sl.lote_producto_id')
            ->where('lp.producto_id', $productoId)
            ->where('sl.sucursal_id', $sucursalId)
            ->where('sl.cantidad', '>', 0)
            ->select(
                'lp.id as lote_id',
                'lp.codigo_lote',
                'lp.fecha_vencimiento',
                DB::raw("GROUP_CONCAT(DISTINCT sl.ubicacion ORDER BY sl.ubicacion SEPARATOR ', ') as ubicacion"),
                DB::raw('SUM(sl.cantidad) as cantidad')
            )
            ->groupBy('lp.id', 'lp.codigo_lote', 'lp.fecha_vencimiento')
            ->orderBy('lp.fecha_vencimiento', 'asc') //FEFO
            ->get();

        return response()->json($lotes);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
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
        $venta = Venta::where('id', $id)->firstOrFail(); 

        Venta::where('id',$id)
            ->update([
                'estado'=> 0
            ]);

        // =========================
        // ANULAR FACTURA
        // =========================
        try {
            $venta->load(['sucursal', 'cliente.persona', 'productos', 'comprobante']);

            $tipoComprobante = strtolower($venta->comprobante->tipo_comprobante);

            if ($tipoComprobante === 'factura') {
                if (!$venta->sucursal || !$venta->sucursal->azur_api_key) {
                    // sin api key, no hace nada
                } else {
                    $response = $this->facturacionService->eliminarComprobante($venta);
                    dd($response);

                    $venta->update(['estado_api' => 'ANULADO','error_api'  => null]);
                }
            }

        } catch (\Exception $e) {
            $venta->update([
                'estado_api' => 'NO ANULADO',
                'error_api'  => $e->getMessage()
            ]);

            report($e);
        }

        return redirect()->route('ventas.index')->with('success', 'Venta anulada');
    }
    public function pdf(Venta $venta)
    {
        $venta->load('sucursal', 'cliente.persona', 'productos', 'comprobante');
        return $this->pdfService->generarComprobante($venta);
    }

    public function pdfA4(Venta $venta)
    {
        $venta->load('sucursal', 'cliente.persona', 'productos', 'comprobante');
        return $this->pdfService->generarComprobanteA4($venta);
    }

    public function reintentarFactura(Venta $venta)
    {
        $venta->load('comprobante');
        //dd($venta->comprobante);
        try {

            $venta->load(['sucursal', 'cliente.persona', 'productos', 'comprobante']);
            //dd($venta->sucursal);
            //dd($venta->sucursal->azur_api_key);
            $tipoComprobante = strtolower(trim($venta->comprobante->tipo_comprobante));
            //dd($venta->comprobante->tipo_comprobante);
            if ($tipoComprobante !== 'factura') {
                return back()->with('error', 'This document is not an invoice');
                dd($venta->sucursal->azur_api_key);
            }
            //return redirect()->route('ventas.index')
            //->with('error', 'TEST ERROR');
            //dd($venta->sucursal->azur_api_key);
            if (!$venta->sucursal || !$venta->sucursal->azur_api_key) {
                return back()->with('error', 'Sucursal sin API KEY configurada');
            }

            $response = $this->facturacionService->emitirFactura($venta);
            //dd($response);
            if (!$response) {
                return redirect()->route('ventas.index')
                    ->with('error', 'No response from invoicing service');
            }

            if (($response['creado'] ?? false) === true) {

                $venta->update([
                    'clave_acceso' => $response['claveacceso'],
                    'estado_api' => 'ENVIADO',
                    'error_api' => null
                ]);

                return redirect()->route('ventas.index')
                    ->with('success', 'Invoice sent successfully');

            } else {

                $errorMsg = $response['errors'][0] ?? 'Unknown error';

                $venta->update([
                    'estado_api' => 'ERROR',
                    'error_api' => $errorMsg
                ]);

                return redirect()->route('ventas.index')
                    ->with('error', $errorMsg);
            }

        } catch (\Exception $e) {

            $venta->update([
                'estado_api' => 'ERROR',
                'error_api' => $e->getMessage()
            ]);

            return redirect()->route('ventas.index')
                ->with('error', 'Unexpected error during retry');
        }
    }

    public function reintentar(int $ventaId)
    {
        $r = FacturacionElectronicaService::make()->emitir($ventaId);

        if ($r->autorizado()) {
            return back()->with('success', "Factura {$r->comprobante->numeroFactura()} autorizada por el SRI.");
        }
        if ($r->pendiente()) {
            return back()->with('info', 'Factura enviada al SRI. La autorizacion se confirmara en breve.');
        }
        if ($r->rechazado()) {
            $errorDetalle = 'Revisa los mensajes del comprobante.';
    
            // Intentamos extraer el mensaje específico del SRI desde el JSON del comprobante
            $comprobante = $r->comprobante;
            if ($comprobante && !empty($comprobante->mensajes)) {
                $mensajesJson = $comprobante->mensajes;
                
                // El SRI puede devolver errores en 'recepcion' (antes de autorizar) o en 'autorizacion'
                $etapas = ['autorizacion', 'recepcion'];
                
                foreach ($etapas as $etapa) {
                    if (!empty($mensajesJson[$etapa]) && is_array($mensajesJson[$etapa])) {
                        // Tomamos el último intento de esa etapa
                        $ultimoIntento = end($mensajesJson[$etapa]);
                        
                        if (!empty($ultimoIntento['mensajes']) && is_array($ultimoIntento['mensajes'])) {
                            // Buscamos el primer mensaje de tipo ERROR o ADVERTENCIA
                            foreach ($ultimoIntento['mensajes'] as $msg) {
                                if (in_array($msg['tipo'] ?? '', ['ERROR', 'ADVERTENCIA'])) {
                                    // Combinamos el mensaje con la información adicional si existe
                                    $errorDetalle = $msg['mensaje'] ?? 'Error desconocido';
                                    if (!empty($msg['informacionAdicional'])) {
                                        $errorDetalle .= ' - ' . $msg['informacionAdicional'];
                                    }
                                    break 2; // Rompemos ambos foreach para salir
                                }
                            }
                        }
                    }
                }
            }
            
            return back()->with('error', 'El SRI ha devuelto el siguiente mensaje: ' . $errorDetalle);
            //return back()->with('error', 'El SRI rechazo la factura. Revisa los mensajes del comprobante.');
        }
        return back()->with('error', 'No se pudo facturar: ' . ($r->error ?? 'error desconocido'));
    }

    public function validarLotes(Request $request)
    {
        $sucursalId = $request->sucursal_id;
        $items = $request->items;

        $loteIds = collect($items)
        ->pluck('lote_id')
        ->unique()
        ->filter()
        ->map(fn($id) => (int) $id);

        $stocks = DB::table('stock_lote')
            ->whereIn('lote_producto_id', $loteIds)
            ->where('sucursal_id', $sucursalId)
            ->where('cantidad', '>', 0)
            ->select('lote_producto_id', DB::raw('SUM(cantidad) as cantidad'))
            ->groupBy('lote_producto_id')
            ->pluck('cantidad', 'lote_producto_id');
        $requeridoPorLote = [];
        foreach ($items as $item) {
            $loteId = (int) $item['lote_id'];
            if (!$loteId) {
                continue;
            }
            $requeridoPorLote[$loteId] = ($requeridoPorLote[$loteId] ?? 0) + (float) $item['cantidad'];
        }

        $response = [];

        foreach ($items as $item) {
            $loteId    = (int) $item['lote_id']; // 
            $stock     = (float) ($stocks[$loteId] ?? 0);
            $requerido = (float) ($requeridoPorLote[$loteId] ?? 0);

            $response[] = [
                'lote_id' => $loteId,
                'ok' => $stock >= $requerido,
                'stock' => $stock,
                'requerido' => $requerido,
            ];
        }

        return response()->json($response);
    }

    /* public function getSecuencial(Request $request)
    {
        $sucursalId = $request->sucursal_id;

        $secuencia = Secuencia::where('sucursal_id', $sucursalId)
            ->first();

        $numero = 1;

        if ($secuencia) {
            $numero = $secuencia->factura + 1;
        }

        return response()->json([
            'numero' => str_pad($numero, 9, '0', STR_PAD_LEFT)
        ]);
    } */
    public function getSecuencial(Request $request)
    {
        $sucursalId = $request->sucursal_id;
        $comprobanteId = $request->comprobante_id;

        $secuencia = Secuencia::where('sucursal_id', $sucursalId)
            ->first();

        $numero = 1;

        if ($secuencia) {

            switch ($comprobanteId) {

                case 1: // Factura
                    $numero = $secuencia->factura + 1;
                    break;

                case 4: // Recibo de Cobro
                    $numero = $secuencia->recibo_cobro + 1;
                    break;

                default:
                    $numero = 1;
                    break;
            }
        }

        return response()->json([
            'numero' => str_pad($numero, 9, '0', STR_PAD_LEFT)
        ]);
    }

    public function productosDisponiblesAjax(Request $request)
    {
        $productos = DB::table('stock_lote as sl')
            ->join('lote_productos as lp', 'lp.id', '=', 'sl.lote_producto_id')
            ->join('productos as p', 'p.id', '=', 'lp.producto_id')
            ->where('sl.sucursal_id', $request->sucursal_id)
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

            

        return response()->json([
            'success' => true,
            'productos' => $productos
        ]);
    }
    
    /**
     * Catálogo general de productos para COTIZACIONES.
     * - Sin filtro por sucursal (no aplica: es una oferta comercial).
     * - Sin filtro por stock (se cotiza aunque no haya existencias).
     * - Solo productos activos (estado = 1).
     * - Ordenado por nombre.
     */
    public function productosCatalogoAjax(Request $request)
    {
        $productos = DB::table('productos as p')
            ->where('p.estado', 1)
            ->select(
                'p.id',
                'p.codigo',
                'p.nombre'
            )
            ->orderBy('p.nombre')
            ->get()
            ->map(function ($producto) {
                $producto->nombre = $this->limpiarTildes($producto->nombre);
                return $producto;
            });

        return response()->json([
            'success'   => true,
            'productos' => $productos
        ]);
    }

    private function consultaVentas(Request $request)
    {
        $user = User::findOrFail(auth()->id());

        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere(
            'pivot.es_default',
            true
        );

        $sucursalesIds = $sucursales->pluck('id');

        $desde = $request->input(
            'desde',
            now()->startOfMonth()->format('Y-m-d')
        );

        $hasta = $request->input(
            'hasta',
            now()->format('Y-m-d')
        );

        $sucursalId = $request->input(
            'sucursal_id',
            $defaultSucursal?->id
        );

        $comprobanteId = (int) $request->input(
            'comprobante_id',
            0
        );

        $query = Venta::with([
            'comprobante',
            'cliente.persona',
            'sucursal',
            'user'
        ])
        ->where('estado', 1);

        if ($sucursalId && $sucursalId !== 'todas') {

            if ($sucursalesIds->contains((int) $sucursalId)) {

                $query->where(
                    'sucursal_id',
                    (int) $sucursalId
                );

            } else {

                $sucursalId = $defaultSucursal?->id;

                if ($sucursalId) {
                    $query->where(
                        'sucursal_id',
                        $sucursalId
                    );
                }
            }
        }

        if (in_array($comprobanteId, [1, 4])) {

            $query->where(
                'comprobante_id',
                $comprobanteId
            );
        }

        if ($desde) {
            $query->whereDate(
                'fecha_hora',
                '>=',
                $desde
            );
        }

        if ($hasta) {
            $query->whereDate(
                'fecha_hora',
                '<=',
                $hasta
            );
        }

        return $query
            ->orderByDesc('fecha_hora')
            ->orderByDesc('id');
    }

    public function ventas(Request $request)
    {
        $user = User::findOrFail(auth()->id());

        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $defaultSucursal = $sucursales->firstWhere(
            'pivot.es_default',
            true
        );

        $otrasSucursales = $sucursales->where(
            'pivot.es_default',
            false
        );

        $sucursalesIds = $sucursales->pluck('id');

        $desde = $request->input(
            'desde',
            now()->startOfMonth()->format('Y-m-d')
        );

        $hasta = $request->input(
            'hasta',
            now()->format('Y-m-d')
        );

        $sucursalId = $request->input(
            'sucursal_id',
            $defaultSucursal?->id
        );

        $comprobanteId = (int) $request->input(
            'comprobante_id',
            0
        );

        $comprobantes = Comprobante::select(
                'id',
                'tipo_comprobante'
            )
            ->where('esquema', 'VEN')
            ->whereIn('id', [1, 4])
            ->get();

        $ventas = $this->consultaVentas($request)->get();

        $totalVentas = $ventas->sum(
            fn ($venta) => (float) $venta->total
        );

        $cantidadVentas = $ventas->count();

        $totalFacturas = $ventas
            ->filter(
                fn ($venta) => (int) $venta->comprobante_id === 1
            )
            ->sum(
                fn ($venta) => (float) $venta->total
            );

        $cantidadFacturas = $ventas
            ->filter(
                fn ($venta) => (int) $venta->comprobante_id === 1
            )
            ->count();

        $totalRecibos = $ventas
            ->filter(
                fn ($venta) => (int) $venta->comprobante_id === 4
            )
            ->sum(
                fn ($venta) => (float) $venta->total
            );

        $cantidadRecibos = $ventas
            ->filter(
                fn ($venta) => (int) $venta->comprobante_id === 4
            )
            ->count();

        return view('reportes.ventas', compact(
            'ventas',
            'sucursales',
            'defaultSucursal',
            'otrasSucursales',
            'sucursalesIds',
            'comprobantes',
            'sucursalId',
            'comprobanteId',
            'desde',
            'hasta',
            'totalVentas',
            'cantidadVentas',
            'totalFacturas',
            'cantidadFacturas',
            'totalRecibos',
            'cantidadRecibos'
        ));
    }

    public function exportarVentas(Request $request)
    {
        $ventas = $this->consultaVentas($request)->get();

        $user = User::findOrFail(auth()->id());

        $sucursales = $user->sucursales()
            ->orderByPivot('es_default', 'desc')
            ->get();

        $sucursalesIds = $sucursales->pluck('id');

        $sucursalId = $request->input(
            'sucursal_id',
            $sucursales->firstWhere(
                'pivot.es_default',
                true
            )?->id
        );

        if ($sucursalId === 'todas') {

            $nombreSucursal = 'Todas';

        } elseif ($sucursalesIds->contains((int) $sucursalId)) {

            $nombreSucursal = $sucursales
                ->firstWhere('id', (int) $sucursalId)
                ?->sucursal ?? 'N/A';

        } else {

            $nombreSucursal = 'N/A';
        }

        $comprobanteId = (int) $request->input(
            'comprobante_id',
            0
        );

        if ($comprobanteId === 1) {

            $nombreComprobante = 'Factura';

        } elseif ($comprobanteId === 4) {

            $nombreComprobante = 'Recibo de Cobro';

        } else {

            $nombreComprobante = 'Todos';
        }

        $desde = $request->input(
            'desde',
            now()->startOfMonth()->format('Y-m-d')
        );

        $hasta = $request->input(
            'hasta',
            now()->format('Y-m-d')
        );

        return Excel::download(
            new VentasExport(
                $ventas,
                $desde,
                $hasta,
                $nombreSucursal,
                $nombreComprobante
            ),
            'reporte_ventas_' .
            now()->format('Ymd_His') .
            '.xlsx'
        );
    }

    /**
     * Reporte de rentabilidad por producto.
     */
    public function rentabilidadProductos(Request $request)
    {
        $data = $this->rentabilidadService->consulta($request);

        return view('reportes.rentabilidad_productos', $data);
    }

    /**
     * Exportar rentabilidad por producto a Excel.
     */
    public function exportarRentabilidadProductos(Request $request)
    {
        $data = $this->rentabilidadService->consulta($request);

        // Nombre de sucursal para el encabezado
        $sucursalId = $data['sucursalId'];

        if ($sucursalId === 'todas') {
            $nombreSucursal = 'Todas';
        } else {
            $nombreSucursal = $data['sucursales']
                ->firstWhere('id', (int) $sucursalId)
                ?->sucursal ?? 'N/A';
        }

        return Excel::download(
            new RentabilidadProductoExport(
                $data['filas'],
                $data['totales'],
                $data['desde'],
                $data['hasta'],
                $nombreSucursal
            ),
            'rentabilidad_productos_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    /**
     * Reporte de ventas por producto.
     */
    public function ventasPorProducto(Request $request)
    {
        $data = $this->ventasPorProductoService->consulta($request);

        return view('reportes.ventas_por_producto', $data);
    }

    /**
     * Exportar ventas por producto a Excel.
     */
    public function exportarVentasPorProducto(Request $request)
    {
        $data = $this->ventasPorProductoService->consulta($request);

        $sucursalId = $data['sucursalId'];

        if ($sucursalId === 'todas') {
            $nombreSucursal = 'Todas';
        } else {
            $nombreSucursal = $data['sucursales']
                ->firstWhere('id', (int) $sucursalId)
                ?->sucursal ?? 'N/A';
        }

        return Excel::download(
            new VentasPorProductoExport(
                $data['filas'],
                $data['totales'],
                $data['desde'],
                $data['hasta'],
                $nombreSucursal,
                $data['ordenamientos'][$data['ordenarPor']] ?? 'Unidades'
            ),
            'ventas_por_producto_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    /**
     * Reporte de valor del inventario.
     */
    public function valorInventario(Request $request)
    {
        $data = $this->valorInventarioService->consulta($request);

        return view('reportes.valor_inventario', $data);
    }

    /**
     * Exportar valor del inventario a Excel.
     */
    public function exportarValorInventario(Request $request)
    {
        $data = $this->valorInventarioService->consulta($request);

        $sucursalId = $data['sucursalId'];

        if ($sucursalId === 'todas') {
            $nombreSucursal = 'Todas';
        } else {
            $nombreSucursal = $data['sucursales']
                ->firstWhere('id', (int) $sucursalId)
                ?->sucursal ?? 'N/A';
        }

        return Excel::download(
            new ValorInventarioExport(
                $data['filas'],
                $data['totales'],
                $nombreSucursal,
                $data['buscar']
            ),
            'valor_inventario_' . now()->format('Ymd_His') . '.xlsx'
        );
    }


    private function limpiarTildes($texto) {
        $tildes = ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 
                'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U'];
        return str_replace(array_keys($tildes), array_values($tildes), $texto);
    }

    // ============================================================
    // BORRADOR DE ITEMS DE VENTA (persistencia simple por usuario)
    // ============================================================

    /**
     * GET /ventas/borrador-items
     * Devuelve los items ACTIVOS del borrador del usuario.
     * (pendientes y error; los procesados NO se muestran)
     */
    public function getBorradorItems()
    {
        $items = VentaItemBorrador::with(['producto', 'loteProducto'])
            ->where('user_id', auth()->id())
            ->activos()
            ->orderBy('orden_fila')
            ->get()
            ->map(function ($item) {
                return [
                    'id'               => $item->id,
                    'producto_id'      => $item->producto_id,
                    'lote_producto_id' => $item->lote_producto_id,
                    'cantidad'         => (int) $item->cantidad,
                    'precio_venta'     => (float) $item->precio_venta,
                    'descuento'        => (float) $item->descuento,
                    'orden_fila'       => (int) $item->orden_fila,
                    'producto_codigo'  => $item->producto?->codigo,
                    'producto_nombre'  => $item->producto?->nombre,
                    'lote_codigo'      => $item->loteProducto?->codigo_lote,
                    'lote_vencimiento' => $item->loteProducto?->fecha_vencimiento,
                    'estado'           => (int) $item->estado,
                    'estado_texto'     => $item->estado_texto,
                    'error_detalle'    => $item->error_detalle,
                ];
            });

        return response()->json([
            'success' => true,
            'items'   => $items,
        ]);
    }

    /**
     * POST /ventas/borrador-items
     * Upsert de item ACTIVO por (user_id, producto_id, lote_producto_id).
     *
     * - Si existe ACTIVO (pendiente o error) → actualiza y vuelve a PENDIENTE.
     * - Si NO existe activo (solo hay procesados históricos) → CREA uno nuevo.
     *   Los procesados quedan intactos como historial.
     */
    public function upsertBorradorItem(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'producto_id'      => 'required|exists:productos,id',
            'lote_producto_id' => 'required|exists:lote_productos,id',
            'cantidad'         => 'required|integer|min:1',
            'precio_venta'     => 'required|numeric|min:0',
            'descuento'        => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $userId = auth()->id();

        // Buscar SOLO entre los activos (pendiente o error)
        $item = VentaItemBorrador::where('user_id', $userId)
            ->where('producto_id', $request->producto_id)
            ->where('lote_producto_id', $request->lote_producto_id)
            ->activos()
            ->first();

        if ($item) {
            // Actualizar item activo y volver a PENDIENTE (limpia error)
            $item->update([
                'cantidad'      => $request->cantidad,
                'precio_venta'  => $request->precio_venta,
                'descuento'     => $request->descuento ?? 0,
                'estado'        => VentaItemBorrador::ESTADO_PENDIENTE,
                'error_detalle' => null,
            ]);
        } else {
            // No hay activo → crear nuevo (aunque existan procesados históricos)
            $siguienteOrden = (int) VentaItemBorrador::where('user_id', $userId)
                ->activos()
                ->max('orden_fila') + 1;

            $item = VentaItemBorrador::create([
                'user_id'          => $userId,
                'producto_id'      => $request->producto_id,
                'lote_producto_id' => $request->lote_producto_id,
                'cantidad'         => $request->cantidad,
                'precio_venta'     => $request->precio_venta,
                'descuento'        => $request->descuento ?? 0,
                'orden_fila'       => $siguienteOrden,
                'estado'           => VentaItemBorrador::ESTADO_PENDIENTE,
            ]);
        }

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
     * DELETE /ventas/borrador-items/{id}
     * Elimina físicamente un item ACTIVO del borrador del usuario.
     * No permite borrar procesados (historial).
     */
    public function deleteBorradorItem($id)
    {
        VentaItemBorrador::where('user_id', auth()->id())
            ->where('id', $id)
            ->activos()
            ->delete();

        return response()->json(['success' => true]);
    }

    /**
     * PATCH /ventas/borrador-items/{id}/orden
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

        VentaItemBorrador::where('user_id', auth()->id())
            ->where('id', $id)
            ->activos()
            ->update(['orden_fila' => $request->orden_fila]);

        return response()->json(['success' => true]);
    }

    /**
     * DELETE /ventas/borrador-items
     * Limpia todos los items ACTIVOS del borrador del usuario.
     * Los procesados NO se tocan (historial).
     */
    public function clearBorradorItems()
    {
        VentaItemBorrador::where('user_id', auth()->id())
            ->activos()
            ->delete();

        return response()->json(['success' => true]);
    }

}
