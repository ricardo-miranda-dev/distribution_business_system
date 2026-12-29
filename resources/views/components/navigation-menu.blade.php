<div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Inicio</div>
                            <a class="nav-link" href="{{ route('panel')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-layer-group"></i></div>
                                Panel
                            </a>
                            
                            <div class="sb-sidenav-menu-heading">Módulos</div>
                            @can('ver-proveedore')
                            <a class="nav-link" href="{{ route('proveedores.index')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-truck"></i></div>
                                Proveedores
                            </a>
                            @endcan
                            @can('ver-compra')
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsCompras" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-store"></i></div>
                                Compras
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayoutsCompras" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('compras.index')}}">Ver</a>
                                    @can('crear-compra')
                                    <a class="nav-link" href="{{ route('compras.create')}}">Crear</a>
                                    @endcan
                                </nav>
                            </div>
                            @endcan
                            @can('ver-cliente')
                            <a class="nav-link" href="{{ route('clientes.index')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-handshake"></i></div>
                                Clientes
                            </a>
                            @endcan
                            @can('ver-venta')
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsVentas" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                                Ventas
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            
                            <div class="collapse" id="collapseLayoutsVentas" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('ventas.index')}}">Consultar Ventas</a>
                                    @can('crear-venta')
                                    <a class="nav-link" href="{{ route('ventas.create')}}">Registrar Ventas</a>
                                    @endcan
                                    <a class="nav-link" href="{{ route('cotizaciones.index')}}">Cotización</a>
                                    <a class="nav-link" href="{{ route('ventas.indexfv')}}">Consultar Facturas</a>
                                    <a class="nav-link" href="{{ route('ventas.indexrv')}}">Consultar Recibos de Cobro</a>
                                </nav>
                            </div>
                            @endcan
                            @can('ver-producto')
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsProductos" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-brands fa-shopify"></i></div>
                                Productos
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            
                            <div class="collapse" id="collapseLayoutsProductos" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('productos.index')}}">Productos</a>
                                    @can('ver-categoria')
                                    <a class="nav-link" href="{{ route('categorias.index')}}">
                                        Categorías
                                    </a>
                                    @endcan
                                    @can('ver-presentacione')
                                    <a class="nav-link" href="{{ route('presentaciones.index')}}">
                                        
                                        Presentaciones
                                    </a>
                                    @endcan
                                    @can('ver-marca')
                                    <a class="nav-link" href="{{ route('marcas.index')}}">
                                        
                                        Marcas
                                    </a>
                                    @endcan
                                </nav>
                            </div>
                            @endcan
                            <a class="nav-link" href="{{ route('precioproductos.index')}}">
                                <div class="sb-nav-link-icon"><i class="fa-regular fa-money-bill-1"></i></div>
                                Lista de Precios
                            </a>

<!--                             
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsContabilidad">
                                <div class="sb-nav-link-icon">
                                    <i class="fa-solid fa-calculator"></i>
                                </div>
                                Contabilidad
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>

                            <div class="collapse" id="collapseLayoutsContabilidad">
                                <nav class="sb-sidenav-menu-nested nav">

                                    <a class="nav-link" href="{{ route('demo.dashboard-contable') }}">
                                        Dashboard Contable
                                    </a>

                                    <a class="nav-link" href="{{ route('accounts.index') }}">
                                        Plan de Cuentas
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.asientos-contables') }}">
                                        Asientos Contables
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.periodos-contables') }}">
                                        Períodos Contables
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.centros-costo') }}">
                                        Centros de Costo
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.libro-diario') }}">
                                        Libro Diario
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.libro-mayor') }}">
                                        Libro Mayor
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.balance-comprobacion') }}">
                                        Balance de Comprobación
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.estado-resultados') }}">
                                        Estado de Resultados
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.balance-general') }}">
                                        Balance General
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.cuentas-cobrar') }}">
                                        Cuentas por Cobrar
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.cuentas-pagar') }}">
                                        Cuentas por Pagar
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.iva-retenciones') }}">
                                        IVA y Retenciones
                                    </a>

                                    <a class="nav-link" href="{{ route('demo.configuracion-contable') }}">
                                        Configuración Contable
                                    </a>

                                </nav>
                            </div> -->
                            {{-- ===================== GARAJE ===================== --}}
<!-- <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsGaraje" aria-expanded="false" aria-controls="collapseLayoutsGaraje">
    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-parking"></i></div>
    Garaje
    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse" id="collapseLayoutsGaraje" data-bs-parent="#sidenavAccordion">
    <nav class="sb-sidenav-menu-nested nav">
        <a class="nav-link" href="{{ route('garaje.entrada') }}">Entrada de Vehículo</a>
        <a class="nav-link" href="{{ route('garaje.salida') }}">Salida y Cobro</a>
        <a class="nav-link" href="{{ route('garaje.tickets.index') }}">Tickets</a>
        <div class="sb-sidenav-menu-heading">Configuración</div>
        <a class="nav-link" href="{{ route('garaje.tipos-vehiculo.index') }}">Tipos de Vehículo</a>
        <a class="nav-link" href="{{ route('garaje.cubiculos.index') }}">Cubículos</a>
        <a class="nav-link" href="{{ route('garaje.cubiculos.mapa') }}">Mapa de Cubículos</a>
        <a class="nav-link" href="{{ route('garaje.tarifas.index') }}">Tarifas</a>
        <div class="sb-sidenav-menu-heading">Análisis</div>
        <a class="nav-link" href="{{ route('garaje.display') }}" target="_blank">
            Pantalla Pública (TV) <i class="fas fa-external-link-alt fa-xs ms-1"></i>
        </a>
    </nav>
</div> -->
{{-- =================== FIN GARAJE =================== --}}

                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsFinanzas">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-dollar-sign"></i></div>
                                Finanzas
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>

                            <div class="collapse" id="collapseLayoutsFinanzas">
                                <nav class="sb-sidenav-menu-nested nav">

                                    <a class="nav-link" href="{{ route('cajas.index') }}">Caja Diaria</a>
                                    <a class="nav-link" href="{{ route('cajas.report') }}">Reporte de Caja</a>
                                    <a class="nav-link" href="{{ route('anticipos.index') }}">Anticipos</a>
                                    <a class="nav-link" href="{{ route('abonos.index') }}">Abonos</a>
                                    <a class="nav-link" href="{{ route('gastos.index') }}">Gastos</a>

                                </nav>
                            </div>
                            <!-- REPORTES -->
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsReportes">
                                <div class="sb-nav-link-icon">
                                    <i class="fa-solid fa-chart-column"></i>
                                </div>
                                Reportes
                                <div class="sb-sidenav-collapse-arrow">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>

                            <div class="collapse" id="collapseLayoutsReportes">
                                <nav class="sb-sidenav-menu-nested nav">

                                    <a class="nav-link" href="{{ route('reportes.ventas') }}">
                                        Reporte de Ventas
                                    </a>
                                    <a class="nav-link" href="{{ route('reportes.rentabilidad-productos') }}">
                                        Rentabilidad&nbsp;x&nbsp;SKU
                                    </a>
                                    <a class="nav-link" href="{{ route('reportes.ventas-por-producto') }}">
                                        Venta&nbsp;x&nbsp;SKU
                                    </a>
                                    <a class="nav-link" href="{{ route('reportes.valor-inventario') }}">
                                        Valor&nbsp;de&nbsp;Inventario
                                    </a>
                                    <a class="nav-link" href="{{ route('cajas.report') }}">
                                        Reporte&nbsp;de&nbsp;Caja
                                    </a>

                                </nav>
                            </div>
                            
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsStock" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                                Stock
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayoutsStock" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('stocks.producto')}}">Stock x Producto</a>
                                    
                                    <a class="nav-link" href="{{ route('stocks.lote')}}">Stock x Lote</a>

                                    <a class="nav-link" href="{{ route('posicionamiento.create')}}">Posicionamiento</a>
                                    
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsMovimientos" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-right-left"></i></div>
                                Movimientos
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayoutsMovimientos" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">

                                    <a class="nav-link" href="{{ route('movimientos.index')}}">Consultar Movimientos</a>

                                    <a class="nav-link" href="{{ route('movimientos.create')}}">Movimiento Individual</a>
                                    
                                    <a class="nav-link" href="{{ route('movimientos.bulk')}}">Movimiento&nbsp;&nbsp;&nbsp; en&nbsp;Bulk&nbsp;&nbsp;&nbsp;</a>
                                    
                                </nav>
                            </div>                            
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsCRM" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                                CRM
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayoutsCRM" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('cliecategorias.index')}}">Categorías de Clientes</a>
                                    
                                    <!-- <a class="nav-link" href="!#">Campañas</a> -->
                                    
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsSucursales" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-city"></i></div>
                                Sucursales
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayoutsSucursales" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('sucursales.index')}}">Sucursales</a>
                                    
                                    <a class="nav-link" href="{{ route('usuariosxsucursales.index')}}">Usuarios x Sucursal</a>
                                    
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Otros</div>
                            @can('ver-user')
                            <a class="nav-link" href="{{ route('users.index')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>
                                Usuarios
                            </a>
                            @endcan
                            @can('ver-role')
                            <a class="nav-link" href="{{ route('roles.index')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-person-circle-plus"></i></div>
                                Roles
                            </a>
                            @endcan
                            

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Bienvenido:</div>
                        {{auth()->user()->name}}
                    </div>
                </nav>
            </div>
