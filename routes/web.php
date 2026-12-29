<?php

use App\Http\Controllers\AbonoController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AnticipoController;
use App\Http\Controllers\CajaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteCategoriaController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\PosicionamientoController;
use App\Http\Controllers\PrecioProductoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\UsuarioSucursalController;
use App\Models\PrecioProducto;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('/', function () {
//    return view('template');
//});
Route::get('/login', [LoginController::class,'index'])->name('login');
Route::post('/login',[LoginController::class,'login']);
Route::get('/logout',[LogoutController::class,'logout'])->name('logout');

Route::get('/', [HomeController::class,'index'])->name('panel');


Route::prefix('ventas/borrador-items')->name('ventas.borrador-items.')->group(function () {
    Route::get('/', [VentaController::class, 'getBorradorItems'])->name('index');
    Route::post('/', [VentaController::class, 'upsertBorradorItem'])->name('upsert');
    Route::delete('/{id}', [VentaController::class, 'deleteBorradorItem'])->name('delete');
    Route::patch('/{id}/orden', [VentaController::class, 'updateBorradorItemOrden'])->name('orden');
    Route::delete('/', [VentaController::class, 'clearBorradorItems'])->name('clear');
});

Route::prefix('compras/borrador-items')->name('compras.borrador-items.')->group(function () {
    Route::get('/', [CompraController::class, 'getBorradorItems'])->name('index');
    Route::post('/', [CompraController::class, 'storeBorradorItem'])->name('store');
    Route::put('/{id}', [CompraController::class, 'updateBorradorItem'])->name('update');
    Route::delete('/{id}', [CompraController::class, 'deleteBorradorItem'])->name('delete');
    Route::patch('/{id}/orden', [CompraController::class, 'updateBorradorItemOrden'])->name('orden');
    Route::delete('/', [CompraController::class, 'clearBorradorItems'])->name('clear');
});

//Route::resource('productos', ProductoController::class);
Route::get('/cajas/report', [CajaController::class, 'report'])->name('cajas.report');
Route::get('cajas/{id}/detalle', [CajaController::class, 'detalle'])->name('cajas.detalle');
Route::get('/cajas/{id}/ticket-cierre', [CajaController::class, 'ticketCierre'])->name('cajas.ticket-cierre');

Route::post(
    '/cotizaciones/item/editar',
    [CotizacionController::class, 'editarItem']
);

Route::post(
    'cotizaciones/eliminar-item',
    [CotizacionController::class, 'eliminarItem']
)->name('cotizaciones.eliminar-item');

Route::get('/cotizaciones/productos-disponibles',
    [CotizacionController::class, 'productosDisponibles']);

Route::post('/cotizaciones/{id}/adicionar-item',
    [CotizacionController::class, 'adicionarItem']);    

Route::post(
    '/clientes/store-ajax',
    [ClienteController::class, 'storeAjax']
)->name('clientes.store.ajax');

Route::get('/clientes/listado', [ClienteController::class, 'listado']);

Route::post(
    '/cotizaciones/{cotizacion}/cambiar-cliente',
    [CotizacionController::class, 'cambiarCliente']
)->name('cotizaciones.cambiar-cliente');

Route::get('/movimientos/bulk', [KardexController::class, 'bulkindex'])
    ->name('movimientos.bulk');

Route::get('/movimientos/producto-info-mov', [KardexController::class, 'productoMovimientoInfo'])
    ->name('movimientos.prodinfomov');  
    
Route::post('/movimientos/bulk/store',[KardexController::class, 'storeBulk']
    )->name('movimientos.bulk.store');

    // Reportes
    // Reporte: Ventas General
    Route::get('/reportes/ventas', [VentaController::class, 'ventas'])
        ->name('reportes.ventas');

    Route::get('/reportes/ventas/excel',[VentaController::class, 'exportarVentas'])
        ->name('reportes.ventas.excel');
    
    // Reporte: Rentabilidad x SKU
    Route::get('reportes/rentabilidad-productos',
        [VentaController::class, 'rentabilidadProductos'])
        ->name('reportes.rentabilidad-productos');

    Route::get('reportes/rentabilidad-productos/excel',
        [VentaController::class, 'exportarRentabilidadProductos'])
        ->name('reportes.rentabilidad-productos.excel');
    
    // Reporte: Ventas por Producto
    Route::get('reportes/ventas-por-producto',
        [VentaController::class, 'ventasPorProducto'])
        ->name('reportes.ventas-por-producto');

    Route::get('reportes/ventas-por-producto/excel',
        [VentaController::class, 'exportarVentasPorProducto'])
        ->name('reportes.ventas-por-producto.excel');
        
    // Reporte: Valor del Inventario
    Route::get('reportes/valor-inventario',
        [VentaController::class, 'valorInventario'])
        ->name('reportes.valor-inventario');

    Route::get('reportes/valor-inventario/excel',
        [VentaController::class, 'exportarValorInventario'])
        ->name('reportes.valor-inventario.excel');

Route::get(
    'productos/{producto}/registro-exitoso',
    [ProductoController::class, 'registroExitoso']
)->name('productos.registro-exitoso');

Route::get('ventas/{venta}/factura-electronica', [VentaController::class, 'reintentar'])
    ->name('ventas.factura-electronica');

Route::get('/ventas/secuencial', [VentaController::class, 'getSecuencial'])
    ->name('ventas.secuencial');

Route::get('/ventas/facturasv', [VentaController::class, 'indexfv'])
    ->name('ventas.indexfv');

Route::get('/ventas/recibosv', [VentaController::class, 'indexrv'])
    ->name('ventas.indexrv');

Route::post(
    '/kardex/guardar-ubicaciones-referenciales',
    [KardexController::class, 'guardarUbicacionesReferenciales']
)->name('kardex.guardarUbicacionesReferenciales');

Route::get(
    '/ventas/productos-disponibles',
    [VentaController::class, 'productosDisponiblesAjax']
)->name('ventas.productos.ajax');

Route::get('/movimientos/bulk', [KardexController::class, 'bulkindex'])
    ->name('movimientos.bulk');

Route::resource('accounts', AccountController::class);

Route::prefix('demo')->group(function () {

    Route::view('/dashboard-contable', 'demo.dashboardcon')
        ->name('demo.dashboard-contable');

    Route::view('/asientos-contables', 'demo.asientos')
        ->name('demo.asientos-contables');

    Route::view('/periodos-contables', 'demo.periodos')
        ->name('demo.periodos-contables');

    Route::view('/centros-costo', 'demo.centros')
        ->name('demo.centros-costo');

    Route::view('/libro-diario', 'demo.librod')
        ->name('demo.libro-diario');

    Route::view('/libro-mayor', 'demo.librom')
        ->name('demo.libro-mayor');

    Route::view('/balance-comprobacion', 'demo.balancec')
        ->name('demo.balance-comprobacion');

    Route::view('/estado-resultados', 'demo.estresult')
        ->name('demo.estado-resultados');

    Route::view('/balance-general', 'demo.balanceg')
        ->name('demo.balance-general');

    Route::view('/cuentas-cobrar', 'demo.cxc')
        ->name('demo.cuentas-cobrar');

    Route::view('/cuentas-pagar', 'demo.cxp')
        ->name('demo.cuentas-pagar');

    Route::view('/iva-retenciones', 'demo.ivaret')
        ->name('demo.iva-retenciones');

    Route::view('/configuracion-contable', 'demo.configcont')
        ->name('demo.configuracion-contable');

});

Route::resources([
    'categorias' => CategoriaController::class,
    'presentaciones' => PresentacionController::class,
    'marcas' => MarcaController::class,
    'productos' => ProductoController::class,
    'clientes' => ClienteController::class,
    'proveedores' => ProveedorController::class,
    'compras' => CompraController::class,
    'ventas' => VentaController::class,
    'users' => UserController::class,
    'roles' => RoleController::class,
    'profile' => ProfileController::class,
    'sucursales' => SucursalController::class,
    'usuariosxsucursales' => UsuarioSucursalController::class,
    'movimientos' => KardexController::class,
    'cliecategorias' => ClienteCategoriaController::class,
    'precioproductos' => PrecioProductoController::class,
    'cotizaciones' => CotizacionController::class,
    'cajas' => CajaController::class,
    'gastos' => GastoController::class,
    'anticipos' => AnticipoController::class,
    'abonos' => AbonoController::class,
]);

Route::get('stocks/producto', [StockController::class, 'producto'])
    ->name('stocks.producto');

Route::get('stocks/lote', [StockController::class, 'lote'])
    ->name('stocks.lote');

Route::get('ventas/producto-info/{id}', [VentaController::class, 'getProductoInfo']);

Route::get('ventas/lotes/{producto}', [VentaController::class, 'getLotes']);

Route::get('ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
Route::get('ventas/{venta}/pdfA4', [VentaController::class, 'pdfA4'])->name('ventas.pdfA4');

Route::get('cotizaciones/{cot}/pdf', [CotizacionController::class, 'pdf'])->name('cotizaciones.pdf');

Route::get('ventas/{venta}/reintentar', [VentaController::class, 'reintentarFactura'])->name('ventas.reintentar');

Route::get('cotizaciones/{cotizacion}/consolidar', [CotizacionController::class, 'consolidar'])
    ->name('cotizaciones.consolidar');

Route::post('ventas/validar-lotes', [VentaController::class, 'validarLotes']);

Route::post('/cajas/abrir', [CajaController::class, 'abrir'])->name('cajas.abrir');
Route::post('/cajas/cerrar', [CajaController::class, 'cerrar'])->name('cajas.cerrar');
Route::get('/cajas/activa/{sucursalId}', [CajaController::class, 'activa'])->name('cajas.activa');

Route::get('lotes/por-producto/{producto}', [KardexController::class, 'lotesPorProducto']);

Route::get('productos/{id}/precio-venta', [ProductoController::class, 'getPrecioVenta']);

Route::get('productos/{producto}/ubicacion-referencial', [ProductoController::class, 'ubicacionReferencial']);

Route::get('/posicionamiento/create', [PosicionamientoController::class, 'create'])->name('posicionamiento.create');

Route::get('/ubicaciones/{loteId}', [PosicionamientoController::class, 'ubicacionesPorLote']);

Route::post('/stock-ubicacion', [PosicionamientoController::class, 'stockPorUbicacion']);

Route::post('/posicionamiento/mover', [PosicionamientoController::class, 'mover'])->name('posicionamiento.mover');


// ==================== GARAJE ====================
Route::middleware(['auth'])
    ->prefix('garaje')
    ->name('garaje.')
    ->group(function () {

        // Entrada y salida
        Route::get('entrada',  [\App\Http\Controllers\Garaje\EntradaController::class, 'index'])->name('entrada');
        Route::post('entrada', [\App\Http\Controllers\Garaje\EntradaController::class, 'store'])->name('entrada.store');

        Route::get('salida',  [\App\Http\Controllers\Garaje\SalidaController::class, 'index'])->name('salida');
        Route::post('salida/buscar', [\App\Http\Controllers\Garaje\SalidaController::class, 'buscar'])->name('salida.buscar');
        Route::post('salida/{ticket}/cerrar', [\App\Http\Controllers\Garaje\SalidaController::class, 'cerrar'])->name('salida.cerrar');

        // Tickets
        Route::get('tickets', [\App\Http\Controllers\Garaje\TicketController::class, 'index'])->name('tickets.index');
        Route::get('tickets/{ticket}', [\App\Http\Controllers\Garaje\TicketController::class, 'show'])->name('tickets.show');
        Route::get('tickets/{ticket}/print', [\App\Http\Controllers\Garaje\TicketController::class, 'print'])->name('tickets.print');
        Route::post('tickets/{ticket}/anular', [\App\Http\Controllers\Garaje\TicketController::class, 'anular'])->name('tickets.anular');

        // CRUDs admin
        Route::resource('tipos-vehiculo', \App\Http\Controllers\Garaje\TipoVehiculoController::class)
            ->parameters(['tipos-vehiculo' => 'tipos_vehiculo']);
        Route::get('cubiculos/mapa', [\App\Http\Controllers\Garaje\CubiculoController::class, 'mapa'])
            ->name('cubiculos.mapa');
        Route::resource('cubiculos', \App\Http\Controllers\Garaje\CubiculoController::class);
        Route::resource('tarifas',   \App\Http\Controllers\Garaje\TarifaController::class);
    });

// Pantalla publica (sin auth)
Route::get('/garaje-display', function () {
    $total = \App\Models\Cubiculo::count();
    $libres = \App\Models\Cubiculo::where('estado', 'libre')->count();
    return view('garaje.display.pantalla', compact('total', 'libres'));
})->name('garaje.display');


Route::get('/401', function () {
    return view('pages.401');
});

//Route::get('/login', function () {
//    return view('auth.login');
//});
//Route::view('/panel', 'panel.index')->name('panel');
//Route::get('/panel', function () {
//    return view('panel.index');
//});
