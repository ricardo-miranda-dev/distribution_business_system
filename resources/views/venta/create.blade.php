@extends('template')

@section('title','Crear Venta')

@push('css')

<style>
    #descripcion{
        resize: none;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
@if(session('error'))

<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}"
    });
</script>

@endif

@if(session('success'))

<script>
    Swal.fire({
        icon: 'success',
        title: 'Correcto',
        text: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
    });
</script>

@endif
<div class="container-fluid px-4">
        <h1 class="mt-4"> Crear Venta</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('ventas.index')}}">Ventas</a></li>
            <li class="breadcrumb-item active">Crear Venta</li>
        </ol>
        
        <form action="{{ route('ventas.store')}}" method='post' >
            @csrf
            <div class="container mt-4">
                <div class="row gy-4">
                    <!-- Compra producto -->
                    <div class="col-md-8">
                        <div class="text-white p-1 bg-primary text-center">
                            Detalles de la venta
                        </div>  
                        <div class="p-3 border border-3 border-primary">
                            <div class="row">
                                <div class="col-md-11">
                                    <label for='producto_id' class="form-label">Producto:</label>
                                    <select name="producto_id" id="producto_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione el producto">
                                        @foreach ($productos as $item)
                                        <option value="{{$item->id}}">
                                            {{$item->codigo}} - {{$item->nombre}}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                </div>
                                <div class="col-md-1">
                                    <label for='producto_id' class="form-label">&nbsp;</label>
                                    <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    onclick="recargarProductos()">
                                        <i class="fa-solid fa-rotate"></i>
                                    </button>
                                </div>
                                <div class="col-md-4 gy-4"> <!-- invisible-->
                                    <label for='cantidad' class="form-label">Lote:</label>
                                    <select id="lote_id" class="form-control"></select>
                                </div>
                                <div class="col-md-4 gy-4">
                                    <label for='cantidad' class="form-label">Ubicación:</label>
                                    <input disabled type="text" id="ubicacion" class="form-control">
                                </div>
                                <div class="col-md-4 gy-4">
                                    <label for='cantidad' class="form-label">En stock:</label>
                                    <input disabled type="text" id="stock_lote" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label for='cantidad' class="form-label">Cantidad:</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" placeholder="">
                                </div>
                                
                                <div class="col-md-4">
                                    <label for='precio_venta' class="form-label">Precio de venta:</label>
                                    <input type="hidden" name="precio_venta" id="precio_venta" class="form-control" placeholder="" step="0.1">
                                    <input type="text" name="precio_ven_imp" id="precio_ven_imp" class="form-control" placeholder="" step="0.1">
                                </div>
                                <div class="col-md-4">
                                    <label for='descuento' class="form-label">Descuento:</label>
                                    <input type="number" name="descuento" id="descuento" class="form-control" placeholder="" step="0.1">
                                </div>
                                <div class="col-md-8 text-end">
                                    <div id="precio-venta-buttons">
                                        <button type="button" id="pvp-button" class="btn btn-primary">PVP</button>
                                        <button type="button" id="p2-button" class="btn btn-primary">P2</button>
                                        <button type="button" id="p3-button" class="btn btn-primary">P3</button>
                                    </div>
                                </div>
                                <div class="col-md-6 gy-4 text-left">
                                    <button
                                        type="button"
                                        class="btn btn-info btn-sm"
                                        onclick="reordenarFilas()">

                                        <i class="fa-solid fa-sort"></i>
                                        Reordenar
                                    </button>
                                </div>
                                <div class="col-md-6 gy-4 text-end">
                                    <button id="btn-agregar" type="button" class="btn btn-primary">Agregar</button>
                                </div>
                                <!-- Tabla detalles de la compra -->
                                <div class="col-md-12 gy-4">
                                    <div class="table-responsive">
                                        <table id="tabla-detalle" class="table table-hover">
                                            <thead class="table-dark bg-primary text-white" >
                                                <tr>
                                                    <th>Nro</th>
                                                    <th>Producto</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio</th>
                                                    <th>Descuento</th>
                                                    <th>Subtotal</th>
                                                    <th>Estado</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="fila-placeholder" >
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Subtotal: </th>
                                                    <th class="text-end" ><span id="sumas"></span></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">IVA: </th>
                                                    <th class="text-end"><span id="iva"></span></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Total: </th>
                                                    <th class="text-end"><input type="hidden" name="total" value="0" id="inputTotal"><span id="total"></span></th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button id="cancelar" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelarModal">Cancelar Venta</button>

                                </div>
                            </div>
                        </div>  
                    </div>
                    <!-- Producto -->
                    <div class="col-md-4">
                        <div class="text-white p-1 bg-secondary text-center">
                            Datos generales
                        </div>  
                        <div class="p-3 border border-3 border-secondary">
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Sucursal:</label>

                                    <select name="sucursal_id" id="sucursal_id"
                                            class="form-control @error('sucursal_id') is-invalid @enderror"
                                            required>

                                        {{-- DEFAULT PRIMERO --}}
                                        @if($defaultSucursal)
                                            <option value="{{ $defaultSucursal->id }}" selected>
                                                {{ $defaultSucursal->sucursal }} (Principal)
                                            </option>
                                        @endif

                                        {{-- RESTO --}}
                                        @foreach($otrasSucursales as $sucursal)
                                            <option value="{{ $sucursal->id }}">
                                                {{ $sucursal->sucursal }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('sucursal_id')
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='cliente_id' class="form-label">Cliente:</label>
                                    <select name="cliente_id" id="cliente_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione" data-size="4" required>
                                        @foreach ($clientes as $item)
                                            <?php  
                                                $s='';
                                            ?>
                                            @if($item->id==1) {{$s='selected';}} @endif
                                            <option {{$s}} value="{{$item->id}}">{{$item->razon_social}}</option>
                                            
                                        @endforeach                                                 
                                    </select>
                                    @error('cliente_id') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="mt-2 mb-2">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary"
                                        onclick="abrirModalCliente()"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                        Nuevo cliente
                                    </button>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='comprobante_id' class="form-label">Tipo comprobante:</label>
                                    <select name="comprobante_id" id="comprobante_id" class="form-control selectpicker show-tick"  title="Seleccione" required>
                                        @foreach ($comprobantes as $item)
                                            @if($item->id>1)
                                            <option selected value="{{$item->id}}">{{$item->tipo_comprobante}}</option>
                                            @endif
                                        @endforeach                                                 
                                    </select>
                                    @error('comprobante_id') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='numero_comprobante' class="form-label">Número de comprobante:</label>
                                    <input required
                                    readonly
                                    type="text"
                                    name="numero_comprobante"
                                    id="numero_comprobante"
                                    class="form-control"
                                    value="{{ str_pad($numeroComprobante, 9, '0', STR_PAD_LEFT) }}">
                                    @error('numero_comprobante') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for='impuesto' class="form-label">Impuesto(IVA):</label>
                                    <input readonly type="text" name="impuesto" id="impuesto" class="form-control border-secondary" >
                                    @error('impuesto') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for='fecha' class="form-label">Fecha:</label>
                                    <input readonly type="text" name="fecha" id="fecha" class="form-control border-secondary" value="<?php echo date('Y-m-d') ?>" >
                                    <?php  
                                    use Carbon\Carbon;
                                    $fecha_hora = Carbon::now()->toDateTimeString();
                                    ?>                                    
                                    <input readonly type="hidden" name="fecha_hora" id="fecha_hora" value="{{$fecha_hora}}">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='forma_pago' class="form-label">Forma de Pago:</label>
                                    <select name="forma_pago" id="forma_pago" class="form-control"  >
                                            <option value="1">EFECTIVO</option>
                                            <option value="2">TRANSFERENCIA</option>
                                            <option value="3">TARJETA</option>                                               
                                    </select>
                                    @error('forma_pago') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                
                                <input type="hidden" name="user_id" id="user_id"  value="{{auth()->user()->id}}">
                                
                                <div class="col-md-12 gy-4 text-center">
                                    <button id="guardar" type="submit" class="btn btn-primary">Guardar</button>

                                </div>
                            </div>
                        </div>
                    </div> 
                </div>                
            </div>            
        </form>
        
        <!-- Modal -->
        <div class="modal fade" id="cancelarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Confirmación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                ¿Seguro que deseas anular la venta?
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button id="btncancelarVenta" type="button" class="btn btn-danger" data-bs-dismiss="modal">Confirmar</button>
              </div>
            </div>
          </div>
        </div>

                        
                        
</div>
                        
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>-->

<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('partials.scripts-calculo-iva')
@if(session('venta_pdf_id'))
<script>
    window.open("{{ route('ventas.pdf', session('venta_pdf_id')) }}", "_blank");
</script>
@endif
{{-- ============================================================
     BLOQUE 1: VARIABLES GLOBALES Y HELPERS DE ESTADO
     ============================================================ --}}
<script>
    // Variables globales del carrito
    let cont = 0;
    let subtotal = [];
    let sumas = 0;
    let iva = 0;
    let total = 0;

    // Flag para saber si ya se restauró el borrador (evita AJAX antes de tiempo)
    let borradorListo = false;

    // ============================================================
    // RENDER DE CELDA DE ESTADO
    // estado: 1 = Pendiente, 2 = Error, 3 = Procesado
    // ============================================================
    function renderEstadoCell(estado, errorDetalle)
    {
        estado = parseInt(estado || 1);

        if (estado === 2) {
            // ERROR: badge + detalle (escapado)
            let detalle = errorDetalle || 'Error desconocido';
            let detalleEscapado = $('<div>').text(detalle).html();

            return '<span class="badge bg-danger">Error</span>' +
                   '<div class="small text-danger mt-1" ' +
                        'style="max-width:200px; word-break:break-word;" ' +
                        'title="' + detalleEscapado + '">' +
                        detalleEscapado +
                   '</div>';
        }

        if (estado === 3) {
            return '<span class="badge bg-success">Procesado</span>';
        }

        // Pendiente (default)
        return '<span class="badge bg-warning text-dark">Pendiente</span>';
    }
</script>

{{-- ============================================================
     BLOQUE 2: INICIALIZACIÓN (document.ready)
     ============================================================ --}}
<script>
    $(document).ready(function () {

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();

        // Evitar submit con Enter (salvo en textarea)
        $('form').on('keydown', function (e) {
            if (e.key === 'Enter' && !$(e.target).is('textarea')) {
                e.preventDefault();
            }
        });

        // Cambio de sucursal → recalcular secuencial
        $('select[name="sucursal_id"]').change(function () {
            cargarSecuencial();
        });

        // Cambio de comprobante → recalcular secuencial
        $('#comprobante_id').change(function () {
            cargarSecuencial();
        });

        // Cambio de producto → traer lotes (FEFO) y precio
        $('#producto_id').change(function () {
            cargarLotesYPrecio($(this).val());
        });

        // Cambio de lote → ubicación y stock
        $('#lote_id').change(function () {
            let selected = $(this).find(':selected');
            $('#ubicacion').val(selected.data('ubicacion'));
            $('#stock_lote').val(selected.data('stock'));
        });

        // Botón agregar
        $('#btn-agregar').click(function () {
            agregarProducto();
        });

        // Impuesto inicial
        $('#impuesto').val('0.00');

        // Botón cancelar venta (modal)
        $('#btncancelarVenta').click(function () {
            cancelarVenta();
        });

        // Secuencial inicial
        cargarSecuencial();

        // Ocultar botones guardar/cancelar mientras no haya items
        disableButtons();

        // ============================================================
        // RESTAURAR BORRADOR (último paso, porque depende de todo lo anterior)
        // ============================================================
        restaurarBorrador();
    });
</script>

{{-- ============================================================
     BLOQUE 3: CARGA DE DATOS (lotes, precio, secuencial)
     ============================================================ --}}
<script>
    /**
     * Trae lotes FEFO y precio del producto seleccionado.
     */
    function cargarLotesYPrecio(productoId)
    {
        let sucursalId = $('select[name="sucursal_id"]').val();

        if (!productoId || !sucursalId) return;

        // 1. Lotes FEFO
        $.ajax({
            url: `/ventas/lotes/${productoId}`,
            data: { sucursal_id: sucursalId },
            success: function (lotes) {

                let select = $('#lote_id');
                select.empty();

                if (lotes.length === 0) {
                    select.append(`<option value="">Sin stock</option>`);
                    return;
                }

                lotes.forEach(function (lote) {
                    select.append(`
                        <option value="${lote.lote_id}"
                            data-ubicacion="${lote.ubicacion}"
                            data-stock="${lote.cantidad}">
                            ${lote.codigo_lote} | Vence: ${lote.fecha_vencimiento}
                        </option>
                    `);
                });

                // Seleccionar FEFO (primero)
                select.val(lotes[0].lote_id).trigger('change');
            }
        });

        // 2. Precio
        $.ajax({
            url: `/ventas/producto-info/${productoId}`,
            data: { sucursal_id: sucursalId },
            success: function (res) {

                let precioPvp = parseFloat(res.precio).toFixed(2);
                $('#precio_ven_imp').val(precioPvp);
                $('#precio_venta').val(precioPvp);

                let p2 = res.p2;
                let p3 = res.p3;

                $('#pvp-button').hide();
                p2 > 0 ? $('#p2-button').show() : $('#p2-button').hide();
                p3 > 0 ? $('#p3-button').show() : $('#p3-button').hide();

                // Handlers de los botones PVP/P2/P3
                $('#pvp-button').off('click').on('click', function () {
                    $('#precio_ven_imp').val(res.precio);
                    $('#precio_venta').val(res.precio);
                    $('#pvp-button').hide();
                    p2 > 0 ? $('#p2-button').show() : $('#p2-button').hide();
                    p3 > 0 ? $('#p3-button').show() : $('#p3-button').hide();
                });

                $('#p2-button').off('click').on('click', function () {
                    $('#precio_ven_imp').val(p2);
                    $('#precio_venta').val(p2);
                    $('#p2-button').hide();
                    $('#pvp-button').show();
                    p3 > 0 ? $('#p3-button').show() : $('#p3-button').hide();
                });

                $('#p3-button').off('click').on('click', function () {
                    $('#precio_ven_imp').val(p3);
                    $('#precio_venta').val(p3);
                    $('#p3-button').hide();
                    $('#pvp-button').show();
                    p2 > 0 ? $('#p2-button').show() : $('#p2-button').hide();
                });
            }
        });
    }

    /**
     * Trae el siguiente secuencial según sucursal + comprobante.
     */
    function cargarSecuencial()
    {
        let sucursalId = $('select[name="sucursal_id"]').val();
        let comprobanteId = $('#comprobante_id').val();

        if (!sucursalId || !comprobanteId) return;

        $.ajax({
            url: "{{ route('ventas.secuencial') }}",
            data: {
                sucursal_id: sucursalId,
                comprobante_id: comprobanteId
            },
            success: function (response) {
                $('#numero_comprobante').val(response.numero);
            }
        });
    }

    /**
     * Recarga el catálogo de productos (botón refresh).
     */
    function recargarProductos(callback = null)
    {
        $.ajax({
            url: "{{ route('ventas.productos.ajax') }}",
            method: 'GET',
            data: { sucursal_id: $('#sucursal_id').val() },
            success: function (response) {

                if (!response.success) return;

                let select = $('#producto_id');
                select.selectpicker('destroy');
                select.empty();

                response.productos.forEach(function (producto) {
                    select.append(
                        $('<option>', {
                            value: producto.id,
                            text: producto.codigo + ' - ' + producto.nombre
                        })
                    );
                });

                select.selectpicker('refresh');

                if (typeof callback === 'function') callback();

                Swal.fire({
                    icon: 'success',
                    title: 'Productos actualizados',
                    timer: 1200,
                    showConfirmButton: false
                });
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'No se pudo actualizar el catálogo'
                });
            }
        });
    }
</script>

{{-- ============================================================
     BLOQUE 4: INPUT DE PRECIO (sanitización)
     ============================================================ --}}
<script>
    $('#precio_ven_imp').on('input', function () {

        let valor = $(this).val();

        // Solo números y punto decimal
        valor = valor.replace(/[^0-9.]/g, '');

        // Evitar múltiples puntos
        let partes = valor.split('.');
        if (partes.length > 2) {
            valor = partes[0] + '.' + partes.slice(1).join('');
        }

        $(this).val(valor);

        let precioPvp = parseFloat($(this).val());

        if (isNaN(precioPvp) || precioPvp <= 0) {
            $('#precio_venta').val(0);
            return;
        }

        $('#precio_venta').val(precioPvp.toFixed(2));
    });
</script>

{{-- ============================================================
     BLOQUE 5: AGREGAR / ACTUALIZAR / ELIMINAR ITEMS
     ============================================================ --}}
<script>
    /**
     * Agrega un producto al carrito (o actualiza si ya existe).
     */
    function agregarProducto()
    {
        let dataProducto = document.getElementById('producto_id').value.split("_");
        let idProducto = dataProducto[0];
        let Producto = $('#producto_id option:selected').text();
        let loteTexto = $('#lote_id option:selected').text();
        let nameProducto = Producto.split("-")[1];
        let namelote = loteTexto.split("|")[0];
        let productoLote = nameProducto + ' - ' + namelote;
        let cantidad = $('#cantidad').val();
        let precioPvp = $('#precio_ven_imp').val() || $('#precio_venta').val();
        let descuento = $('#descuento').val();
        let stock = $('#stock_lote').val();
        let loteActual = $('#lote_id').val();

        if (descuento == '') descuento = 0;

        // ============================================================
        // DETECTAR FILA EXISTENTE (mismo producto + lote)
        // ============================================================
        let filaExistente = null;

        $('#tabla-detalle tbody tr').each(function () {
            let productoFila = $(this).data('producto');
            let loteFila = $(this).data('lote');

            if (productoFila == idProducto && loteFila == loteActual) {
                filaExistente = $(this);
                return false;
            }
        });

        if (filaExistente) {
            let cantidadActual = filaExistente.find('input[name="arraycantidad[]"]').val();
            let precioActual = filaExistente.find('input[name="arrayprecioventa[]"]').val();
            let descuentoActual = filaExistente.find('input[name="arraydescuento[]"]').val();

            Swal.fire({
                title: 'Producto ya agregado',
                html: `
                    <label>Cantidad</label>
                    <input id="swalCantidad" class="form-control" value="${cantidadActual}">
                    <label class="mt-2">Precio</label>
                    <input id="swalPrecio" class="form-control" value="${precioActual}">
                    <label class="mt-2">Descuento</label>
                    <input id="swalDescuento" class="form-control" value="${descuentoActual}">
                `,
                showCancelButton: true,
                confirmButtonText: 'Actualizar'
            }).then(function (result) {
                if (result.isConfirmed) {
                    actualizarProductoExistente(filaExistente);
                }
            });

            return;
        }

        // ============================================================
        // VALIDACIONES
        // ============================================================
        if (idProducto == '' || cantidad == '') {
            showModal('Faltan campos por llenar', 'error');
            return;
        }

        if (!(parseInt(cantidad) > 0 && parseInt(cantidad) % 1 == 0 && parseFloat(descuento) >= 0 && parseFloat(precioPvp) > 0)) {
            showModal('Valores incorrectos', 'error');
            return;
        }

        if (!(parseFloat(cantidad) <= parseFloat(stock))) {
            showModal('Stock insuficiente', 'error');
            return;
        }

        // ============================================================
        // CÁLCULOS
        // ============================================================
        subtotal[cont] = lineSubtotalConIva(cantidad, precioPvp, descuento);
        const totales = recalcularDesdeArraySubtotales(subtotal);
        sumas = totales.subtotalSinIva;
        iva = totales.iva;
        total = totales.total;

        let precioVisible = precioSinIvaVisual(precioPvp);
        let subtotalVisible = Number((subtotal[cont] / FACTOR_IVA).toFixed(2));

        // ============================================================
        // CONSTRUIR FILA (con columna Estado)
        // ============================================================
        let fila = '<tr' +
            ' id="fila' + cont + '"' +
            ' data-cont="' + cont + '"' +
            ' data-producto="' + idProducto + '"' +
            ' data-lote="' + loteActual + '"' +
            ' data-estado="1">' +

            '<td>' +
                '<input type="number" class="form-control form-control-sm orden-fila" ' +
                    'value="' + (cont + 1) + '" min="1" style="width:80px">' +
                '<input type="hidden" name="arrayordenfila[]" value="' + (cont + 1) + '">' +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' +
                '<input type="hidden" name="arrayidlote[]" value="' + loteActual + '">' +
                productoLote +
            '</td>' +
            '<td class="td-cantidad">' +
                '<input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' +
                cantidad +
            '</td>' +
            '<td class="td-precio">' +
                '<input type="hidden" name="arrayprecioventa[]" value="' + precioPvp + '">' +
                '<span title="PVP con IVA: $' + parseFloat(precioPvp).toFixed(2) + '">' +
                    precioVisible.toFixed(2) +
                '</span>' +
            '</td>' +
            '<td class="td-descuento">' +
                '<input type="hidden" name="arraydescuento[]" value="' + descuento + '">' +
                descuento +
            '</td>' +
            '<td class="td-subtotal">' + subtotalVisible + '</td>' +
            '<td class="td-estado">' + renderEstadoCell(1, null) + '</td>' +
            '<td>' +
                '<button type="button" class="btn btn-danger" ' +
                    'onclick="eliminarProducto(' + cont + ')">' +
                    '<i class="fa-solid fa-trash"></i>' +
                '</button>' +
            '</td>' +
            '</tr>';

        $('#tabla-detalle').append(fila);

        // ============================================================
        // PERSISTIR EN BORRADOR (upsert por user+producto+lote)
        // ============================================================
        persistirItemBorrador({
            producto_id: idProducto,
            lote_producto_id: loteActual,
            cantidad: cantidad,
            precio_venta: precioPvp,
            descuento: descuento
        });

        // Limpiar y actualizar estado
        limpiarCampos();
        cont++;
        disableButtons();

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }

    /**
     * Actualiza una fila existente (mismo producto + lote).
     */
    function actualizarProductoExistente(fila)
    {
        let cantidad = parseFloat($('#swalCantidad').val());
        let precio = parseFloat($('#swalPrecio').val());
        let descuento = parseFloat($('#swalDescuento').val());

        let indice = parseInt(fila.data('cont'));

        let nuevoSubtotal = lineSubtotalConIva(cantidad, precio, descuento);
        subtotal[indice] = nuevoSubtotal;

        fila.find('input[name="arraycantidad[]"]').val(cantidad);
        fila.find('input[name="arrayprecioventa[]"]').val(precio);
        fila.find('input[name="arraydescuento[]"]').val(descuento);

        reconstruirFilaVisual(fila, cantidad, precio, descuento, nuevoSubtotal);

        recalcularTotalesGenerales();

        // Persistir actualización en borrador
        // (el upsert reactiva a PENDIENTE y limpia error si lo tenía)
        persistirItemBorrador({
            producto_id: fila.data('producto'),
            lote_producto_id: fila.data('lote'),
            cantidad: cantidad,
            precio_venta: precio,
            descuento: descuento
        });
    }

    /**
     * Reconstruye visualmente una fila tras actualizar.
     */
    function reconstruirFilaVisual(fila, cantidad, precio, descuento, subtotalLinea)
    {
        let precioVisible = precioSinIvaVisual(precio);
        let subtotalVisible = Number((subtotalLinea / FACTOR_IVA).toFixed(2));

        fila.find('.td-cantidad').html(
            '<input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' +
            cantidad
        );

        fila.find('.td-precio').html(
            '<input type="hidden" name="arrayprecioventa[]" value="' + precio + '">' +
            '<span title="PVP con IVA: $' + precio.toFixed(2) + '">' +
                precioVisible.toFixed(2) +
            '</span>'
        );

        fila.find('.td-descuento').html(
            '<input type="hidden" name="arraydescuento[]" value="' + descuento + '">' +
            descuento
        );

        fila.find('.td-subtotal').html(subtotalVisible.toFixed(2));
    }

    /**
     * Recalcula totales generales (subtotal, IVA, total).
     */
    function recalcularTotalesGenerales()
    {
        const totales = recalcularDesdeArraySubtotales(subtotal);

        sumas = totales.subtotalSinIva;
        iva = totales.iva;
        total = totales.total;

        $('#sumas').html(sumas.toFixed(2));
        $('#iva').html(iva.toFixed(2));
        $('#total').html(total.toFixed(2));

        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        disableButtons();
    }

    /**
     * Elimina un producto del carrito (visual + BD borrador).
     */
    function eliminarProducto(id)
    {
        const filaEliminar = $('#fila' + id);
        const itemId = filaEliminar.attr('data-borrador-item-id');

        // Borrar del borrador en servidor (físico)
        if (itemId && borradorListo) {
            $.ajax({
                url: "{{ route('ventas.borrador-items.delete', ['id' => '__ID__']) }}"
                        .replace('__ID__', itemId),
                method: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function () { /* silencioso */ }
            });
        }

        // Borrar visualmente
        if (subtotal[id] !== undefined) {
            delete subtotal[id];
        }

        filaEliminar.remove();

        const totales = recalcularDesdeArraySubtotales(subtotal);
        sumas = totales.subtotalSinIva;
        iva = totales.iva;
        total = totales.total;
        disableButtons();

        // Actualizar visuales de totales
        $('#sumas').html(sumas.toFixed(2));
        $('#iva').html(iva.toFixed(2));
        $('#total').html(total.toFixed(2));
        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }

    /**
     * Cancela la venta completa (limpia todo, incluyendo borrador en BD).
     */
    function cancelarVenta()
    {
        $('#tabla-detalle > tbody').empty();

        // Fila placeholder con 8 columnas (incluye Estado)
        let fila = '<tr>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
                    '</tr>';
        $('#tabla-detalle').append(fila);

        $('#sumas').html(0); sumas = 0;
        $('#iva').html(0); iva = 0;
        $('#total').html(0); total = 0;
        cont = 0;
        subtotal = [];

        limpiarCampos();
        disableButtons();

        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();

        // Limpiar borrador en servidor (pendientes y error, no procesados)
        if (borradorListo) {
            $.ajax({
                url: "{{ route('ventas.borrador-items.clear') }}",
                method: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function () { /* silencioso */ }
            });
        }
    }

    /**
     * Limpia los campos del formulario de producto.
     */
    function limpiarCampos()
    {
        let select = $('#producto_id');
        select.selectpicker();
        select.selectpicker('val', '');

        $('#lote_id').empty();
        $('#lote_id').append('<option selected value=""></option>');
        $('#ubicacion').val('');
        $('#stock_lote').val('');

        $('#cantidad').val('');
        $('#descuento').val('');
        $('#stock').val('');
        $('#precio_ven_imp').val('');
        $('#precio_venta').val('');

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }

    /**
     * Muestra toast de notificación.
     */
    function showModal(message, icon)
    {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({ icon: icon, title: message });
    }

    /**
     * Habilita/deshabilita botones guardar/cancelar según haya items.
     */
    function disableButtons()
    {
        if (total == 0) {
            $('#guardar').hide();
            $('#cancelar').hide();
        } else {
            $('#guardar').show();
            $('#cancelar').show();
        }
    }
</script>

{{-- ============================================================
     BLOQUE 6: PERSISTENCIA EN BORRADOR (AJAX)
     ============================================================ --}}
<script>
    /**
     * Upsert de un item en el borrador del usuario.
     * El backend decide si crea o actualiza (por user+producto+lote activo).
     */
    function persistirItemBorrador(data)
    {
        if (!borradorListo) return;

        $.ajax({
            url: "{{ route('ventas.borrador-items.upsert') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                producto_id: data.producto_id,
                lote_producto_id: data.lote_producto_id,
                cantidad: data.cantidad,
                precio_venta: data.precio_venta,
                descuento: data.descuento
            },
            success: function (response) {
                if (response.success && response.item) {

                    // Buscar la fila correspondiente y actualizar su estado + id borrador
                    $('#tabla-detalle tbody tr').each(function () {
                        if (
                            $(this).data('producto') == data.producto_id &&
                            $(this).data('lote') == data.lote_producto_id
                        ) {
                            $(this).attr('data-borrador-item-id', response.item.id);
                            $(this).attr('data-estado', response.item.estado);
                            $(this).find('.td-estado').html(
                                renderEstadoCell(response.item.estado, response.item.error_detalle)
                            );
                            return false;
                        }
                    });
                }
            }
        });
    }
</script>

{{-- ============================================================
     BLOQUE 7: RESTAURAR BORRADOR AL CARGAR
     ============================================================ --}}
<script>
    /**
     * Restaura los items activos (pendientes y error) del borrador
     * del usuario al cargar la página.
     */
    function restaurarBorrador()
    {
        $.ajax({
            url: "{{ route('ventas.borrador-items.index') }}",
            method: 'GET',
            success: function (response) {

                if (!response.success || !response.items || response.items.length === 0) {
                    borradorListo = true;
                    return;
                }

                // Limpiar tabla y contadores
                $('#tabla-detalle tbody').empty();
                cont = 0;
                subtotal = [];
                sumas = 0;
                iva = 0;
                total = 0;

                response.items.forEach(function (item) {

                    const idProducto = item.producto_id;
                    const loteId = item.lote_producto_id;
                    const cantidad = item.cantidad;
                    const precioPvp = parseFloat(item.precio_venta);
                    const descuento = parseFloat(item.descuento || 0);

                    const nameProducto = item.producto_nombre || '';
                    const namelote = (item.lote_codigo || '') +
                                     ' | Vence: ' + (item.lote_vencimiento || '');
                    const productoLote = nameProducto + ' - ' + namelote;

                    // Calcular subtotal
                    subtotal[cont] = lineSubtotalConIva(cantidad, precioPvp, descuento);
                    const totales = recalcularDesdeArraySubtotales(subtotal);
                    sumas = totales.subtotalSinIva;
                    iva = totales.iva;
                    total = totales.total;

                    let precioVisible = precioSinIvaVisual(precioPvp);
                    let subtotalVisible = Number((subtotal[cont] / FACTOR_IVA).toFixed(2));

                    // Reconstruir fila (con estado real del borrador)
                    let fila = '<tr' +
                        ' id="fila' + cont + '"' +
                        ' data-cont="' + cont + '"' +
                        ' data-producto="' + idProducto + '"' +
                        ' data-lote="' + loteId + '"' +
                        ' data-borrador-item-id="' + item.id + '"' +
                        ' data-estado="' + item.estado + '">' +

                        '<td>' +
                            '<input type="number" class="form-control form-control-sm orden-fila" ' +
                                'value="' + (cont + 1) + '" min="1" style="width:80px">' +
                            '<input type="hidden" name="arrayordenfila[]" value="' + (cont + 1) + '">' +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' +
                            '<input type="hidden" name="arrayidlote[]" value="' + loteId + '">' +
                            productoLote +
                        '</td>' +
                        '<td class="td-cantidad">' +
                            '<input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' +
                            cantidad +
                        '</td>' +
                        '<td class="td-precio">' +
                            '<input type="hidden" name="arrayprecioventa[]" value="' + precioPvp + '">' +
                            '<span title="PVP con IVA: $' + precioPvp.toFixed(2) + '">' +
                                precioVisible.toFixed(2) +
                            '</span>' +
                        '</td>' +
                        '<td class="td-descuento">' +
                            '<input type="hidden" name="arraydescuento[]" value="' + descuento + '">' +
                            descuento +
                        '</td>' +
                        '<td class="td-subtotal">' + subtotalVisible + '</td>' +
                        '<td class="td-estado">' +
                            renderEstadoCell(item.estado, item.error_detalle) +
                        '</td>' +
                        '<td>' +
                            '<button type="button" class="btn btn-danger" ' +
                                'onclick="eliminarProducto(' + cont + ')">' +
                                '<i class="fa-solid fa-trash"></i>' +
                            '</button>' +
                        '</td>' +
                        '</tr>';

                    $('#tabla-detalle').append(fila);
                    cont++;
                });

                // Actualizar totales visuales
                $('#sumas').html(sumas.toFixed(2));
                $('#iva').html(iva.toFixed(2));
                $('#total').html(total.toFixed(2));
                $('#impuesto').val(iva);
                $('#inputTotal').val(total);
                disableButtons();

                borradorListo = true;
            },
            error: function () {
                borradorListo = true;
            }
        });
    }
</script>

{{-- ============================================================
     BLOQUE 8: REORDENAR FILAS (con persistencia en borrador)
     ============================================================ --}}
<script>
    function reordenarFilas()
    {
        let filas = $('#tabla-detalle tbody tr').not('#fila-placeholder').get();

        filas.sort(function (a, b) {
            let ordenA = parseInt($(a).find('.orden-fila').val());
            let ordenB = parseInt($(b).find('.orden-fila').val());
            return ordenA - ordenB;
        });

        $.each(filas, function (index, fila) {
            $('#tabla-detalle tbody').append(fila);
        });

        $('#tabla-detalle tbody tr').not('#fila-placeholder').each(function (index) {

            let orden = index + 1;
            $(this).find('.orden-fila').val(orden);
            $(this).find('input[name="arrayordenfila[]"]').val(orden);

            // Persistir orden en borrador
            const itemId = $(this).attr('data-borrador-item-id');
            if (itemId && borradorListo) {
                $.ajax({
                    url: "{{ route('ventas.borrador-items.orden', ['id' => '__ID__']) }}"
                            .replace('__ID__', itemId),
                    method: 'PATCH',
                    data: { _token: "{{ csrf_token() }}", orden_fila: orden },
                    success: function () { /* silencioso */ }
                });
            }
        });
    }
</script>

{{-- ============================================================
     BLOQUE 9: MODAL NUEVO CLIENTE
     ============================================================ --}}
<script>
    function abrirModalCliente()
    {
        Swal.fire({
            title: 'Nuevo cliente',
            width: 900,
            html: `
                <div class="container-fluid text-start">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo cliente</label>
                            <select id="swal_tipo_persona" class="form-select">
                                <option value="natural">Natural</option>
                                <option value="juridica">Jurídica</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombre / Razón social</label>
                            <input type="text" id="swal_razon_social" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Ciudad</label>
                            <input type="text" id="swal_ciudad" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono</label>
                            <input type="text" id="swal_telefono" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Correo</label>
                            <input type="email" id="swal_correo" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" id="swal_direccion" class="form-control">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo documento</label>
                            <select id="swal_documento_id" class="form-select">
                                @foreach($documentos as $documento)
                                    <option value="{{$documento->id}}">
                                        {{$documento->tipo_documento}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Número documento</label>
                            <input type="text" id="swal_numero_documento" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Categoría</label>
                            <select id="swal_categoria" class="form-select">
                                @foreach($categorias as $categoria)
                                    <option value="{{$categoria->id}}">
                                        {{$categoria->nombre}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            preConfirm: () => {
                return {
                    tipo_persona: $('#swal_tipo_persona').val(),
                    razon_social: $('#swal_razon_social').val(),
                    ciudad: $('#swal_ciudad').val(),
                    telefono: $('#swal_telefono').val(),
                    correo: $('#swal_correo').val(),
                    direccion: $('#swal_direccion').val(),
                    documento_id: $('#swal_documento_id').val(),
                    numero_documento: $('#swal_numero_documento').val(),
                    cliente_categoria_id: $('#swal_categoria').val()
                };
            }
        }).then(function (result) {

            if (!result.isConfirmed) return;

            $.ajax({
                url: "{{ route('clientes.store.ajax') }}",
                method: "POST",
                data: {
                    ...result.value,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {

                    if (response.success) {

                        Swal.close();

                        let selectCliente = $('#cliente_id');

                        selectCliente.append(
                            $('<option>', {
                                value: response.cliente.id,
                                text: response.cliente.nombre
                            })
                        );

                        selectCliente.selectpicker('refresh');

                        setTimeout(function () {
                            selectCliente.selectpicker('val', response.cliente.id);
                            selectCliente.selectpicker('refresh');
                        }, 300);

                        Swal.fire({
                            icon: 'success',
                            title: 'Cliente registrado',
                            timer: 1200,
                            showConfirmButton: false
                        });

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al guardar cliente'
                    });
                }
            });
        });
    }
</script>

<!-- <script>
    $(document).ready(function(){

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();

        $('form').on('keydown', function(e) {
            if (e.key === 'Enter' && !$(e.target).is('textarea')) {
                e.preventDefault();

                // Opcional: si estás en inputs de producto, agregar
                if ($(e.target).closest('#tabla-detalle, .col-md-8').length) {
                    //$('#btn-agregar').click();  //comentado para habilitar compatibilidad con lector barcode
                }
            }
        });

        $('select[name="sucursal_id"]').change(function () {

            /* let sucursalId = $(this).val();

            $.ajax({

                url: "{{ route('ventas.secuencial') }}",

                data: {
                    sucursal_id: sucursalId
                },

                success: function (response) {

                    $('#numero_comprobante')
                        .val(response.numero);
                }
            }); */
            cargarSecuencial();
        });

        $('#comprobante_id').change(function () {
            cargarSecuencial();
        });

        $('#producto_id').change(function () {
            let productoId = $(this).val();
            let sucursalId = $('select[name="sucursal_id"]').val();

            if (!productoId || !sucursalId) return;

            // 1. Traer lotes
            $.ajax({
                url: `/ventas/lotes/${productoId}`,
                data: { sucursal_id: sucursalId },
                success: function (lotes) {

                    let select = $('#lote_id');
                    select.empty();

                    if (lotes.length === 0) {
                        select.append(`<option value="">Sin stock</option>`);
                        return;
                    }

                    // 2. Llenar select
                    lotes.forEach((lote, index) => {
                        select.append(`
                            <option value="${lote.lote_id}" 
                                data-ubicacion="${lote.ubicacion}" 
                                data-stock="${lote.cantidad}">
                                ${lote.codigo_lote} | Vence: ${lote.fecha_vencimiento}
                            </option>
                        `);
                    });

                    // 3. SELECCIONAR FEFO (primero)
                    select.val(lotes[0].lote_id).trigger('change');
                }
            });

            // 4. Traer precio (lo que ya hicimos antes)
            $.ajax({
                url: `/ventas/producto-info/${productoId}`,
                data: { sucursal_id: sucursalId },
                success: function (res) {

                    let precioPvp = parseFloat(res.precio).toFixed(2);
                    $('#precio_ven_imp').val(precioPvp);
                    $('#precio_venta').val(precioPvp);

                    var p2 = res.p2;
                    var p3 = res.p3;

                    $('#pvp-button').hide();

                    if (p2 > 0) {
                        $('#p2-button').show();
                    } else {
                        $('#p2-button').hide();
                    }

                    if (p3 > 0) {
                        $('#p3-button').show();
                    } else {
                        $('#p3-button').hide();
                    }

                    $('#pvp-button').click(function() {
                        $('#precio_ven_imp').val(res.precio);
                        $('#precio_venta').val(res.precio);
                        $('#pvp-button').hide();
                        if (p2 > 0) {
                            $('#p2-button').show();
                        } else {
                            $('#p2-button').hide();
                        }

                        if (p3 > 0) {
                            $('#p3-button').show();
                        } else {
                            $('#p3-button').hide();
                        }
                    });

                    $('#p2-button').click(function() {
                        $('#precio_ven_imp').val(p2);
                        $('#precio_venta').val(p2);
                        $('#p2-button').hide();
                        $('#pvp-button').show();

                        if (p3 > 0) {
                            $('#p3-button').show();
                        } else {
                            $('#p3-button').hide();
                        }
                    });

                    $('#p3-button').click(function() {
                        $('#precio_ven_imp').val(p3);
                        $('#precio_venta').val(p3);
                        $('#p3-button').hide();
                        $('#pvp-button').show();

                        if (p2 > 0) {
                            $('#p2-button').show();
                        } else {
                            $('#p2-button').hide();
                        }
                    });

                }
            });
        });
        $('#lote_id').change(function () {
            let selected = $(this).find(':selected');

            let ubicacion = selected.data('ubicacion');
            let stock = selected.data('stock');

            $('#ubicacion').val(ubicacion);
            $('#stock_lote').val(stock);
        });
        disableButtons();
//        
        $('#btn-agregar').click(function(){
            agregarProducto();            
        });
//        
        $('#impuesto').val('0.00');
//        
        $('#btncancelarVenta').click(function(){            
            cancelarVenta();            
        });

        cargarSecuencial();
        
    });
    
    //function mostrarValores(){
    //    let dataProducto = document.getElementById('producto_id').value.split("_");
    //    $('#stock').val(dataProducto[1]);
    //    $('#precio_venta').val(dataProducto[2]);
        //console.log(dataProducto);
    //}
    $('#precio_ven_imp').on('input', function () {

        // permitir solo números y punto decimal
        let valor = $(this).val();

        valor = valor.replace(/[^0-9.]/g, '');

        // evitar múltiples puntos
        let partes = valor.split('.');

        if (partes.length > 2) {
            valor = partes[0] + '.' + partes.slice(1).join('');
        }

        $(this).val(valor);

        let precioPvp = parseFloat($(this).val());

        if (isNaN(precioPvp) || precioPvp <= 0) {
            $('#precio_venta').val(0);
            return;
        }

        $('#precio_venta').val(precioPvp.toFixed(2));
    });

    function cargarSecuencial() {
        let sucursalId    = $('select[name="sucursal_id"]').val();
        let comprobanteId = $('#comprobante_id').val();

        if (!sucursalId || !comprobanteId) return;

        $.ajax({
            url: "{{ route('ventas.secuencial') }}",
            data: {
                sucursal_id:    sucursalId,
                comprobante_id: comprobanteId
            },
            success: function (response) {
                $('#numero_comprobante').val(response.numero);
            }
        });
    }
    
    let cont =0;
    let subtotal = [];
    let sumas =0;
    let iva=0;
    let total= 0;
    
    function disableButtons(){
        if(total==0){
            $('#guardar').hide();
            $('#cancelar').hide();
        }else{
            $('#guardar').show();
            $('#cancelar').show();
        }
    }
    
    function cancelarVenta(){
        $('#tabla-detalle > tbody').empty();
        let fila = '<tr>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
                    '</tr>';
        $('#tabla-detalle').append(fila);
        $('#sumas').html(0);sumas=0;
        $('#iva').html(0);iva=0;
        $('#total').html(0);total=0;cont=0;subtotal=[];
        limpiarCampos();
        disableButtons();
        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }
    
    function agregarProducto(){
        let dataProducto = document.getElementById('producto_id').value.split("_");
        let idProducto = dataProducto[0];
        let Producto = $('#producto_id option:selected').text();
        let loteTexto = $('#lote_id option:selected').text();
        let nameProducto = Producto.split("-")[1];
        let namelote = loteTexto.split("|")[0];
        let productoLote = nameProducto + ' - ' + namelote;
        let cantidad = $('#cantidad').val();
        let precioPvp = $('#precio_ven_imp').val() || $('#precio_venta').val();
        let descuento = $('#descuento').val();
        let stock = $('#stock_lote').val();

        
        
        if(descuento == ''){
            descuento=0;
        }

        //Repeat ini

        let loteActual = $('#lote_id').val();

        let filaExistente = null;

        $('#tabla-detalle tbody tr').each(function(){

            let productoFila = $(this).data('producto');
            let loteFila = $(this).data('lote');

            if(
                productoFila == idProducto &&
                loteFila == loteActual
            ){
                filaExistente = $(this);
                return false;
            }

        });

        if(filaExistente){

            let cantidadActual =
                filaExistente.find(
                    'input[name="arraycantidad[]"]'
                ).val();

            let precioActual =
                filaExistente.find(
                    'input[name="arrayprecioventa[]"]'
                ).val();

            let descuentoActual =
                filaExistente.find(
                    'input[name="arraydescuento[]"]'
                ).val();

            Swal.fire({

                title: 'Producto ya agregado',

                html: `
                    <label>Cantidad</label>

                    <input
                        id="swalCantidad"
                        class="form-control"
                        value="${cantidadActual}"
                    >

                    <label class="mt-2">Precio</label>

                    <input
                        id="swalPrecio"
                        class="form-control"
                        value="${precioActual}"
                    >

                    <label class="mt-2">Descuento</label>

                    <input
                        id="swalDescuento"
                        class="form-control"
                        value="${descuentoActual}"
                    >
                `,

                showCancelButton: true,

                confirmButtonText: 'Actualizar'

            }).then((result)=>{

                if(result.isConfirmed){

                    actualizarProductoExistente(
                        filaExistente
                    );

                }

            });

            return;
        }

        //Repeat fin
        
        //Validaciones
        if (idProducto!=''&&cantidad!='') {
            if(parseInt(cantidad) > 0 && parseInt(cantidad)%1==0 && parseFloat(descuento) >= 0 && parseFloat(precioPvp) > 0){
                if(parseFloat(cantidad) <= parseFloat(stock)){
                    subtotal[cont] = lineSubtotalConIva(cantidad, precioPvp, descuento);
                    const totales = recalcularDesdeArraySubtotales(subtotal);
                    sumas = totales.subtotalSinIva;
                    iva = totales.iva;
                    total = totales.total;

                    let precioVisible = precioSinIvaVisual(precioPvp);
                    let subtotalVisible = Number((subtotal[cont] / FACTOR_IVA).toFixed(2));

                    let fila='<tr'+
                                ' id="fila'+cont+'"'+
                                ' data-cont="'+cont+'"'+
                                ' data-producto="'+idProducto+'"'+
                                ' data-lote="'+$('#lote_id').val()+'"> '+
                   
                                '<td>'+
                                ' <input '+
                                    'type="number" '+
                                    'class="form-control form-control-sm orden-fila" '+
                                    'value="'+(cont+1)+'" '+
                                    'min="1" '+
                                    'style="width:80px"> '+
                                '<input '+
                                    'type="hidden" '+
                                    'name="arrayordenfila[]" '+
                                    'value="'+(cont+1)+'"> '+
                                '</td>'+
                                '<td>'+
                                    '<input type="hidden" name="arrayidproducto[]" value="'+idProducto+'">'+
                                    '<input type="hidden" name="arrayidlote[]" value="'+$('#lote_id').val()+'">'+
                                    productoLote+
                                '</td>'+
                                '<td class="td-cantidad"><input type="hidden" name="arraycantidad[]" value="'+cantidad+'">'+cantidad+'</td>'+
                                '<td class="td-precio">'+
                                    '<input type="hidden" name="arrayprecioventa[]" value="'+precioPvp+'">'+
                                    '<span title="PVP con IVA: $'+parseFloat(precioPvp).toFixed(2)+'">'+
                                        precioVisible.toFixed(2)+
                                    '</span>'+
                                '</td>'+
                                
                                '<td class="td-descuento"><input type="hidden" name="arraydescuento[]" value="'+descuento+'">'+descuento+'</td>'+
                                '<td class="td-subtotal">'+subtotalVisible+'</td>'+
                                '<td><button type="button" class="btn btn-danger" onclick="eliminarProducto('+cont+')"><i class="fa-solid fa-trash"></i></button></td>'+
                              '</tr>';
                    $('#tabla-detalle').append(fila);
                    limpiarCampos();
                    cont++;
                    disableButtons();
                    
                    $('#pvp-button').hide();
                    $('#p2-button').hide();
                    $('#p3-button').hide();
                }else{
                    showModal('Stock insuficiente', 'error');
                }
                
                
            }else{
                showModal('Valores incorrectos', 'error');
            }
            
            
        } else {
            showModal('Faltan campos por llenar', 'error');
        }
        
        
    }

    function actualizarProductoExistente(fila)
    {
        let cantidad =
            parseFloat($('#swalCantidad').val());

        let precio =
            parseFloat($('#swalPrecio').val());

        let descuento =
            parseFloat($('#swalDescuento').val());

        let indice =
            parseInt(fila.data('cont'));

        let nuevoSubtotal =
            lineSubtotalConIva(
                cantidad,
                precio,
                descuento
            );

        subtotal[indice] = nuevoSubtotal;

        fila.find(
            'input[name="arraycantidad[]"]'
        ).val(cantidad);

        fila.find(
            'input[name="arrayprecioventa[]"]'
        ).val(precio);

        fila.find(
            'input[name="arraydescuento[]"]'
        ).val(descuento);

        reconstruirFilaVisual(
            fila,
            cantidad,
            precio,
            descuento,
            nuevoSubtotal
        );

        recalcularTotalesGenerales();
    }

    function reconstruirFilaVisual(fila, cantidad, precio, descuento, subtotalLinea)
    {
        let precioVisible =
            precioSinIvaVisual(precio);

        let subtotalVisible =
            Number(
                (subtotalLinea / FACTOR_IVA)
                .toFixed(2)
            );

        fila.find('.td-cantidad').html(
            '<input type="hidden" name="arraycantidad[]" value="'+cantidad+'">'+
            cantidad
        );

        fila.find('.td-precio').html(
            '<input type="hidden" name="arrayprecioventa[]" value="'+precio+'">'+
            '<span title="PVP con IVA: $'+precio.toFixed(2)+'">'+
            precioVisible.toFixed(2)+
            '</span>'
        );

        fila.find('.td-descuento').html(
            '<input type="hidden" name="arraydescuento[]" value="'+descuento+'">'+
            descuento
        );

        fila.find('.td-subtotal').html(
            subtotalVisible.toFixed(2)
        );
    }

    function recalcularTotalesGenerales()
    {
        const totales =
            recalcularDesdeArraySubtotales(subtotal);

        sumas = totales.subtotalSinIva;
        iva = totales.iva;
        total = totales.total;

        $('#sumas').html(sumas.toFixed(2));
        $('#iva').html(iva.toFixed(2));
        $('#total').html(total.toFixed(2));

        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        disableButtons();
    }
        
    function eliminarProducto(id){
        if (subtotal[id] !== undefined) {
            delete subtotal[id];
        }

        $('#fila'+id).remove();

        const totales = recalcularDesdeArraySubtotales(subtotal);
        sumas = totales.subtotalSinIva;
        iva = totales.iva;
        total = totales.total;
        disableButtons();
        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }
    
    function showModal(message, icon){
        const   Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                  toast.onmouseenter = Swal.stopTimer;
                  toast.onmouseleave = Swal.resumeTimer;
                }
              });
              Toast.fire({
                icon: icon,
                title: message
              });
    }
    
    function limpiarCampos(){
        let select = $('#producto_id');
        select.selectpicker();
        select.selectpicker('val','');

        $('#lote_id').empty();
        $('#lote_id').append('<option selected value=""></option>');
        $('#ubicacion').val('');
        $('#stock_lote').val('');

        $('#cantidad').val('');
        $('#descuento').val('');
        $('#stock').val('');
        $('#precio_ven_imp').val('');
        $('#precio_venta').val('');

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
    }
</script> -->
<!-- <script>

function abrirModalCliente()
{
    Swal.fire({

        title: 'Nuevo cliente',

        width: 900,

        html: `

            <div class="container-fluid text-start">

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Tipo cliente
                        </label>

                        <select id="swal_tipo_persona"
                                class="form-select">

                            <option value="natural">
                                Natural
                            </option>

                            <option value="juridica">
                                Jurídica
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Nombre / Razón social
                        </label>

                        <input type="text"
                               id="swal_razon_social"
                               class="form-control">
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            Ciudad
                        </label>

                        <input type="text"
                               id="swal_ciudad"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Teléfono
                        </label>

                        <input type="text"
                               id="swal_telefono"
                               class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Correo
                        </label>

                        <input type="email"
                               id="swal_correo"
                               class="form-control">
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-12">
                        <label class="form-label">
                            Dirección
                        </label>

                        <input type="text"
                               id="swal_direccion"
                               class="form-control">
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6">
                        <label class="form-label">
                            Tipo documento
                        </label>

                        <select id="swal_documento_id"
                                class="form-select">

                            @foreach($documentos as $documento)

                                <option value="{{$documento->id}}">
                                    {{$documento->tipo_documento}}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Número documento
                        </label>

                        <input type="text"
                               id="swal_numero_documento"
                               class="form-control">
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-12">
                        <label class="form-label">
                            Categoría
                        </label>

                        <select id="swal_categoria"
                                class="form-select">

                            @foreach($categorias as $categoria)

                                <option value="{{$categoria->id}}">
                                    {{$categoria->nombre}}
                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

            </div>

        `,

        showCancelButton: true,

        confirmButtonText: 'Guardar',

        preConfirm: () => {

            return {

                tipo_persona:
                    $('#swal_tipo_persona').val(),

                razon_social:
                    $('#swal_razon_social').val(),

                ciudad:
                    $('#swal_ciudad').val(),

                telefono:
                    $('#swal_telefono').val(),

                correo:
                    $('#swal_correo').val(),

                direccion:
                    $('#swal_direccion').val(),

                documento_id:
                    $('#swal_documento_id').val(),

                numero_documento:
                    $('#swal_numero_documento').val(),

                cliente_categoria_id:
                    $('#swal_categoria').val()
            };
        }

    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({

                url: "{{ route('clientes.store.ajax') }}",

                method: "POST",

                data: {
                    ...result.value,
                    _token: "{{ csrf_token() }}"
                },

                success: function(response){

                if(response.success){

                    Swal.close();

                    let selectCliente = $('#cliente_id');

                    selectCliente.append(
                        $('<option>', {
                            value: response.cliente.id,
                            text: response.cliente.nombre
                        })
                    );

                    selectCliente.selectpicker('refresh');

                    setTimeout(() => {

                        selectCliente.selectpicker('val', response.cliente.id);
                        selectCliente.selectpicker('refresh');

                    }, 300);

                    Swal.fire({
                        icon: 'success',
                        title: 'Cliente registrado',
                        timer: 1200,
                        showConfirmButton: false
                    });

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });

                }
            },

                error: function(){

                    Swal.fire({
                        icon: 'error',
                        title: 'Error al guardar cliente'
                    });

                }

            });

        }

    });
}

</script> -->
<!-- <script>
    function recargarProductos(callback = null)
{
    $.ajax({

        url: "{{ route('ventas.productos.ajax') }}",

        method: "GET",

        data: {
            sucursal_id: $('#sucursal_id').val()
        },

        success: function(response){
            /* console.log(
                'Respuesta:', response
            ); */

            if(!response.success){
                return;
            }

            let select = $('#producto_id');

            select.selectpicker('destroy');

            select.empty();

            response.productos.forEach(producto => {

                select.append(
                    $('<option>', {
                        value: producto.id,
                        text: producto.codigo + ' - ' + producto.nombre
                    })
                );

            });

            /* console.log(
                'Opciones:',
                select.find('option').length
            ); */

            select.selectpicker('refresh');

            if(typeof callback === 'function'){
                callback();
            }

            Swal.fire({
                icon: 'success',
                title: 'Productos actualizados',
                timer: 1200,
                showConfirmButton: false
            });

        },

        error: function(){

            Swal.fire({
                icon: 'error',
                title: 'No se pudo actualizar el catálogo'
            });

        }

    });
}
</script> -->
<!-- <script>
    function reordenarFilas()
    {
        let filas = $('#tabla-detalle tbody tr').not('#fila-placeholder').get();

        filas.sort(function(a, b){

            let ordenA = parseInt(
                $(a).find('.orden-fila').val()
            );

            let ordenB = parseInt(
                $(b).find('.orden-fila').val()
            );

            return ordenA - ordenB;
        });

        $.each(filas, function(index, fila){

            $('#tabla-detalle tbody').append(fila);

        });

        $('#tabla-detalle tbody tr').not('#fila-placeholder').each(function(index){
            
            let orden = index + 1;

            $(this).find('.orden-fila').val(orden);

            $(this).find('input[name="arrayordenfila[]"]').val(orden);

        });
    }

    //$(document).on(
    //    'change',
    //    '.orden-fila',
    //    reordenarFilas
    //);

    
</script> -->

@endpush




