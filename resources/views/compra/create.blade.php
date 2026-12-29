@extends('template')

@section('title','Crear Compra')

@push('css')

<style>
    #descripcion{
        resize: none;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
        <h1 class="mt-4"> Crear Compra</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('compras.index')}}">Compras</a></li>
            <li class="breadcrumb-item active">Crear compra</li>
        </ol>
        
        <form action="{{ route('compras.store')}}" method='post' >
            @csrf
            <div class="container mt-4">
                <div class="row gy-4">
                    <!-- Compra producto -->
                    <div class="col-md-8">
                        <div class="text-white p-1 bg-primary text-center">
                            Detalles de la compra
                        </div>  
                        <div class="p-3 border border-3 border-primary">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for='producto_id' class="form-label">Producto:</label>
                                    <select name="producto_id" id="producto_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione el producto">
                                        @foreach ($productos as $item)
                                        <option value="{{$item->id}}">{{$item->codigo."-".$item->nombre}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for='cantidad' class="form-label">Cantidad:</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" placeholder="">
                                </div>
                                <div class="col-md-4">
                                    <label for='precio_compra' class="form-label">Precio de compra:</label>
                                    <input type="number" name="precio_compra" id="precio_compra" class="form-control" placeholder="" step="0.0001" onblur="calculaPC()">
                                </div>
                                <div class="col-md-4">
                                    <label for='precio_venta' class="form-label">Subtotal:</label>
                                    <input type="number" name="precio_venta" id="precio_venta" class="form-control" placeholder="" step="0.0001" onblur="calculaST()">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Lote:</label>
                                    <input type="text" id="codigo_lote" class="form-control" value="UNICO">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fecha vencimiento:</label>
                                    <input type="date" id="fecha_vencimiento" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Ubicación:</label>
                                    <input type="text" id="ubicacion" class="form-control">
                                </div>

                                <div class="col-mb-12 gy-4 text-end">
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
                                                    <th>Lote</th>
                                                    <th>Vencimiento</th>
                                                    <th>Ubicación</th>
                                                    <th>Precio&nbsp;compra</th>
                                                    <th>Calculado</th>
                                                    <th>Subtotal</th>  
                                                    <th>Estado</th>                                                  
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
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
                                                    <th></th>
                                                    <th></th>                                                    
                                                    <th colspan="5"></th>
                                                    <th class="text-end">Subtotal: </th>
                                                    <th class="text-end" ><span id="sumas"></span></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th colspan="5"></th>
                                                    <th class="text-end">IVA: </th>
                                                    <th class="text-end"><span id="iva"></span></th>                                                    
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th></th>
                                                    <th></th>
                                                    <th colspan="5"></th>
                                                    <th class="text-end">Total: </th>
                                                    <th class="text-end"><input type="hidden" name="total" value="0" id="inputTotal"><span id="total"></span></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button id="cancelar" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelarModal">Cancelar Compra</button>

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

                                    <select name="sucursal_id"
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
                                    <label for='proveedore_id' class="form-label">Proveedor:</label>
                                    <select name="proveedore_id" id="proveedore_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione" data-size="4">
                                        @foreach ($proveedores as $item)
                                            <option value="{{$item->id}}">{{$item->persona->razon_social}}</option>
                                        @endforeach                                                 
                                    </select>
                                    @error('proveedore_id') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='comprobante_id' class="form-label">Tipo comprobante:</label>
                                    <select name="comprobante_id" id="comprobante_id" class="form-control selectpicker show-tick"  title="Seleccione" >
                                        @foreach ($comprobantes as $item)
                                            <option value="{{$item->id}}">{{$item->tipo_comprobante}}</option>
                                        @endforeach                                                 
                                    </select>
                                    @error('comprobante_id') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='numero_comprobante' class="form-label">Número de comprobante:</label>
                                    <input required type="text" name="numero_comprobante" id="numero_comprobante" class="form-control" placeholder="">
                                    @error('numero_comprobante') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2 gy-3">
                                    <label for='giva' class="form-label">Graba IVA:&nbsp;&nbsp;</label><input class="input-md" checked id="giva" name="giva" type="checkbox">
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
                                    <input type="text" name="fecha" id="fecha" class="form-control border-secondary" value="<?php echo date('Y-m-d') ?>" >
                                    <?php  
                                    use Carbon\Carbon;
                                    $fecha_hora = Carbon::now()->toDateTimeString();
                                    ?>                                    
                                    <input readonly type="hidden" name="fecha_hora" id="fecha_hora" value="{{$fecha_hora}}">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='tipo_pago' class="form-label">Tipo de Pago:</label>
                                    <select id="tipo_pago" name="tipo_pago" class="form-control">
                                        <option value="1">Efectivo</option>
                                        <option value="2">Crédito</option>
                                    </select>
                                </div>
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
                ¿Seguro que deseas cancelar la compra?
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button id="btncancelarCompra" type="button" class="btn btn-danger" data-bs-dismiss="modal">Confirmar</button>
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

    const impuesto = 15;

    // Flag para saber si ya se restauró el borrador
    let borradorListo = false;

    // ============================================================
    // RENDER DE CELDA DE ESTADO
    // estado: 1 = Pendiente, 2 = Error, 3 = Procesado
    // ============================================================
    function renderEstadoCell(estado, errorDetalle)
    {
        estado = parseInt(estado || 1);

        if (estado === 2) {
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

        return '<span class="badge bg-warning text-dark">Pendiente</span>';
    }
</script>

{{-- ============================================================
     BLOQUE 2: INICIALIZACIÓN (document.ready)
     ============================================================ --}}
<script>
    $(document).ready(function () {

        // Cambio de producto → traer precio de venta (pvp)
        $('#producto_id').on('changed.bs.select', function () {

            let productoId = $(this).val();

            if (!productoId) return;

            $.ajax({
                url: '/productos/' + productoId + '/precio-venta',
                method: 'GET',
                success: function (data) {
                    $('#precio_venta').val(data.pvp);
                },
                error: function () {
                    console.error('Error obteniendo precio de venta');
                }
            });
        });

        // Fecha de vencimiento por defecto
        $('#fecha_vencimiento').val(getFechaVencimiento());

        // Ocultar botones guardar/cancelar mientras no haya items
        disableButtons();

        // Botón agregar
        $('#btn-agregar').click(function () {
            agregarProducto();
        });

        // Botón cancelar compra (modal)
        $('#btncancelarCompra').click(function () {
            cancelarCompra();
        });

        // ============================================================
        // RESTAURAR BORRADOR (último paso)
        // ============================================================
        restaurarBorrador();
    });
</script>

{{-- ============================================================
     BLOQUE 3: CÁLCULOS Y HELPERS
     ============================================================ --}}
<script>
    /**
     * Calcula Subtotal (precio_venta) a partir de precio_compra * cantidad.
     */
    function calculaST() {
        var sub = $('#precio_venta').val();
        var cant = $('#cantidad').val();
        var precioC = sub / cant;
        $('#precio_compra').val(precioC);
    }

    /**
     * Calcula Subtotal (precio_venta) a partir de precio_compra * cantidad.
     */
    function calculaPC() {
        var pc = $('#precio_compra').val();
        var cant = $('#cantidad').val();
        var precioS = pc * cant;
        $('#precio_venta').val(precioS);
    }

    /**
     * Fecha de vencimiento por defecto: hoy + 3 años.
     */
    function getFechaVencimiento() {
        let hoy = new Date();
        hoy.setFullYear(hoy.getFullYear() + 3);

        let year = hoy.getFullYear();
        let month = String(hoy.getMonth() + 1).padStart(2, '0');
        let day = String(hoy.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    /**
     * Habilita/deshabilita botones guardar/cancelar según haya items.
     */
    function disableButtons() {
        if (total == 0) {
            $('#guardar').hide();
            $('#cancelar').hide();
        } else {
            $('#guardar').show();
            $('#cancelar').show();
        }
    }

    /**
     * Muestra toast de notificación.
     */
    function showModal(message, icon) {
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
     * Limpia los campos del formulario de producto.
     */
    function limpiarCampos() {
        let select = $('#producto_id');
        select.selectpicker();
        select.selectpicker('val', '');
        $('#cantidad').val('');
        $('#precio_compra').val('');
        $('#precio_venta').val('');
        $('#codigo_lote').val('UNICO');
        $('#fecha_vencimiento').val(getFechaVencimiento());
        $('#ubicacion').val('');
    }
</script>

{{-- ============================================================
     BLOQUE 4: AGREGAR / ACTUALIZAR / ELIMINAR ITEMS
     ============================================================ --}}
<script>
    /**
     * Agrega un producto al carrito de compra.
     * En compras cada "Agregar" es una nueva fila (no hay upsert).
     */
    function agregarProducto()
    {
        let idProducto = $('#producto_id').val();
        let Producto = $('#producto_id option:selected').text();
        let nameProducto = Producto.split("-")[1];
        let cantidad = $('#cantidad').val();
        let precio_compra = $('#precio_compra').val();
        let precio_venta = $('#precio_venta').val();
        let codigo_lote = $('#codigo_lote').val();
        let fecha_vencimiento = $('#fecha_vencimiento').val();
        let ubicacion = $('#ubicacion').val();

        // Validaciones básicas
        if (ubicacion == '') {
            showModal('Debe ingresar la ubicación', 'error');
            return;
        }

        if (codigo_lote == '' || fecha_vencimiento == '') {
            showModal('Debe ingresar lote y fecha de vencimiento', 'error');
            return;
        }

        if (nameProducto == '' || cantidad == '' || precio_compra == '' || precio_venta == '') {
            showModal('Faltan campos por llenar', 'error');
            return;
        }

        if (!(parseInt(cantidad) > 0 && parseInt(cantidad) % 1 == 0 &&
              parseFloat(precio_compra) > 0 && parseFloat(precio_venta) > 0)) {
            showModal('Valores incorrectos', 'error');
            return;
        }

        // ============================================================
        // CÁLCULOS
        // ============================================================
        subtotal[cont] = cantidad * precio_compra;
        sumas += subtotal[cont];

        var giva = document.getElementById('giva');
        if (giva.checked) {
            iva = Number(((sumas / 100) * impuesto).toFixed(2));
        } else {
            iva = 0;
        }

        total = sumas + iva;
        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        // ============================================================
        // CONSTRUIR FILA (con columna Estado)
        // ============================================================
        let fila = '<tr id="fila' + cont + '"' +
            ' data-cont="' + cont + '"' +
            ' data-estado="1">' +

            '<td>' + (cont + 1) + '</td>' +
            '<td>' +
                '<input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' +
                nameProducto +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' +
                cantidad +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="array_lote[]" value="' + codigo_lote + '">' +
                codigo_lote +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="array_vencimiento[]" value="' + fecha_vencimiento + '">' +
                fecha_vencimiento +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="array_ubicacion[]" value="' + ubicacion + '">' +
                ubicacion +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="arraypreciocompra[]" value="' + precio_compra + '">' +
                precio_compra +
            '</td>' +
            '<td>' +
                '<input type="hidden" name="arrayprecioventa[]" value="' + precio_venta + '">' +
                precio_venta +
            '</td>' +
            '<td>' + subtotal[cont] + '</td>' +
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
        // PERSISTIR EN BORRADOR (POST - siempre crea nuevo item)
        // ============================================================
        persistirItemBorrador({
            producto_id: idProducto,
            cantidad: cantidad,
            codigo_lote: codigo_lote,
            fecha_vencimiento: fecha_vencimiento,
            ubicacion: ubicacion,
            precio_compra: precio_compra,
            precio_venta: precio_venta
        }, cont);

        limpiarCampos();
        cont++;
        disableButtons();

        $('#sumas').html(sumas.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#iva').html(iva.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#total').html(total.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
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
                url: "{{ route('compras.borrador-items.delete', ['id' => '__ID__']) }}"
                        .replace('__ID__', itemId),
                method: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function () { /* silencioso */ }
            });
        }

        // Borrar visualmente
        if (subtotal[id] !== undefined) {
            sumas -= subtotal[id];
            delete subtotal[id];
        }

        var giva = document.getElementById('giva');
        if (giva.checked) {
            iva = Number(((sumas / 100) * impuesto).toFixed(2));
        } else {
            iva = 0;
        }

        total = sumas + iva;
        $('#impuesto').val(iva);
        $('#inputTotal').val(total);

        filaEliminar.remove();

        $('#sumas').html(sumas.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#iva').html(iva.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#total').html(total.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        disableButtons();
    }

    /**
     * Cancela la compra completa (limpia todo, incluyendo borrador en BD).
     */
    function cancelarCompra()
    {
        $('#tabla-detalle > tbody').empty();

        // Fila placeholder con 11 columnas (incluye Estado)
        let fila = '<tr>' +
                        '<td></td>' +
                        '<td></td>' +
                        '<td></td>' +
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

        // Limpiar borrador en servidor (pendientes y error, no procesados)
        if (borradorListo) {
            $.ajax({
                url: "{{ route('compras.borrador-items.clear') }}",
                method: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function () { /* silencioso */ }
            });
        }
    }
</script>

{{-- ============================================================
     BLOQUE 5: PERSISTENCIA EN BORRADOR (AJAX)
     ============================================================ --}}
<script>
    /**
     * Crea un item en el borrador del usuario (POST).
     * En compras cada "Agregar" es una nueva fila.
     * Al recibir la respuesta, asigna data-borrador-item-id a la fila.
     */
    function persistirItemBorrador(data, contFila)
    {
        if (!borradorListo) return;

        $.ajax({
            url: "{{ route('compras.borrador-items.store') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                producto_id: data.producto_id,
                cantidad: data.cantidad,
                codigo_lote: data.codigo_lote,
                fecha_vencimiento: data.fecha_vencimiento,
                ubicacion: data.ubicacion,
                precio_compra: data.precio_compra,
                precio_venta: data.precio_venta
            },
            success: function (response) {
                if (response.success && response.item) {

                    // Buscar la fila por data-cont y asignar el id del borrador
                    let fila = $('#fila' + contFila);
                    if (fila.length) {
                        fila.attr('data-borrador-item-id', response.item.id);
                        fila.attr('data-estado', response.item.estado);
                        fila.find('.td-estado').html(
                            renderEstadoCell(response.item.estado, response.item.error_detalle)
                        );
                    }
                }
            }
        });
    }
</script>

{{-- ============================================================
     BLOQUE 6: RESTAURAR BORRADOR AL CARGAR
     ============================================================ --}}
<script>
    /**
     * Restaura los items activos (pendientes y error) del borrador
     * del usuario al cargar la página.
     */
    function restaurarBorrador()
    {
        $.ajax({
            url: "{{ route('compras.borrador-items.index') }}",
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
                    const nameProducto = item.producto_nombre || '';
                    const cantidad = item.cantidad;
                    const codigo_lote = item.codigo_lote;
                    const fecha_vencimiento = item.fecha_vencimiento;
                    const ubicacion = item.ubicacion;
                    const precio_compra = parseFloat(item.precio_compra);
                    const precio_venta = parseFloat(item.precio_venta);

                    // Calcular subtotal
                    subtotal[cont] = cantidad * precio_compra;
                    sumas += subtotal[cont];

                    var giva = document.getElementById('giva');
                    if (giva.checked) {
                        iva = Number(((sumas / 100) * impuesto).toFixed(2));
                    } else {
                        iva = 0;
                    }

                    total = sumas + iva;

                    // Reconstruir fila (con estado real del borrador)
                    let fila = '<tr id="fila' + cont + '"' +
                        ' data-cont="' + cont + '"' +
                        ' data-borrador-item-id="' + item.id + '"' +
                        ' data-estado="' + item.estado + '">' +

                        '<td>' + (cont + 1) + '</td>' +
                        '<td>' +
                            '<input type="hidden" name="arrayidproducto[]" value="' + idProducto + '">' +
                            nameProducto +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="arraycantidad[]" value="' + cantidad + '">' +
                            cantidad +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="array_lote[]" value="' + codigo_lote + '">' +
                            codigo_lote +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="array_vencimiento[]" value="' + fecha_vencimiento + '">' +
                            fecha_vencimiento +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="array_ubicacion[]" value="' + ubicacion + '">' +
                            ubicacion +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="arraypreciocompra[]" value="' + precio_compra + '">' +
                            precio_compra +
                        '</td>' +
                        '<td>' +
                            '<input type="hidden" name="arrayprecioventa[]" value="' + precio_venta + '">' +
                            precio_venta +
                        '</td>' +
                        '<td>' + subtotal[cont] + '</td>' +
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
                $('#impuesto').val(iva);
                $('#inputTotal').val(total);
                $('#sumas').html(sumas.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                $('#iva').html(iva.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                $('#total').html(total.toFixed(2) + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                disableButtons();

                borradorListo = true;
            },
            error: function () {
                borradorListo = true;
            }
        });
    }
</script>

<!-- <script>
    $(document).ready(function(){

        

        $('#producto_id').on('changed.bs.select', function () {

            let productoId = $(this).val();

            if (!productoId) return;

            $.ajax({
                url: '/productos/' + productoId + '/precio-venta',
                method: 'GET',
                success: function(data) {

                    $('#precio_venta').val(data.pvp);

                },
                error: function() {
                    console.error('Error obteniendo precio de venta');
                }
            });

        });

        $('#fecha_vencimiento').val(getFechaVencimiento());

        disableButtons();
        
        $('#btn-agregar').click(function(){
            agregarProducto();            
        });
        
//        $('#impuesto').val(impuesto+'%');
        
        $('#btncancelarCompra').click(function(){            
            cancelarCompra();
            
        });
    });
    
    let cont =0;
    let subtotal = [];
    let sumas =0;
    let iva=0;
    let total= 0;
    
    const impuesto = 15;
    
    function disableButtons(){
        if(total==0){
            $('#guardar').hide();
            $('#cancelar').hide();
        }else{
            $('#guardar').show();
            $('#cancelar').show();
        }
    }
    
    function calculaST() {
        var sub= $('#precio_venta').val();
        var cant=$('#cantidad').val();
        var precioC=sub/cant;
        $('#precio_compra').val(precioC);
    }
    
    function calculaPC() {
        var pc= $('#precio_compra').val();
        var cant=$('#cantidad').val();
        var precioS=pc*cant;
        $('#precio_venta').val(precioS);
    }
    
    function cancelarCompra(){
        $('#tabla-detalle > tbody').empty();
        let fila = '<tr>'+
                        '<td></td>'+
                        '<td></td>'+
                        '<td></td>'+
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
    }
    
    function agregarProducto(){
        let idProducto = $('#producto_id').val();
        let Producto = $('#producto_id option:selected').text();
        let nameProducto = Producto.split("-")[1];
        let cantidad = $('#cantidad').val();
        let precio_compra = $('#precio_compra').val();
        let precio_venta = $('#precio_venta').val();
        let codigo_lote = $('#codigo_lote').val();
        let fecha_vencimiento = $('#fecha_vencimiento').val();
        let ubicacion = $('#ubicacion').val();

        if( ubicacion == ''){
            showModal('Debe ingresar la ubicación', 'error');
            return;
        }

        if(codigo_lote == '' || fecha_vencimiento == ''){
            showModal('Debe ingresar lote y fecha de vencimiento', 'error');
            return;
        }
        
        //Validaciones
        if (nameProducto!=''&&cantidad!=''&&precio_compra!=''&&precio_venta!='') {
            if(parseInt(cantidad) > 0 && parseInt(cantidad)%1==0 && parseFloat(precio_compra) > 0 && parseFloat(precio_venta) > 0){
                //if(parseFloat(precio_venta) > parseFloat(precio_compra)){//comentado para permitir compras de 1 unidad
                if(true){
                    subtotal[cont]=(cantidad*precio_compra);
                    sumas+=subtotal[cont];
                    var giva=document.getElementById('giva');
                    if(giva.checked){
                        iva = Number(((sumas/100)*impuesto).toFixed(2));
                    }else{
                        iva=0;
                    }
                    
                    total=sumas+iva;
                    $('#impuesto').val(iva);
                    $('#inputTotal').val(total);

                    let fila='<tr id="fila'+cont+'">'+                  
                                '<td>'+(cont+1)+'</td>'+
                                '<td><input type="hidden" name="arrayidproducto[]" value="'+idProducto+'">'+nameProducto+'</td>'+
                                '<td><input type="hidden" name="arraycantidad[]" value="'+cantidad+'">'+cantidad+'</td>'+
                                '<td><input type="hidden" name="array_lote[]" value="'+codigo_lote+'">'+codigo_lote+'</td>'+
                                '<td><input type="hidden" name="array_vencimiento[]" value="'+fecha_vencimiento+'">'+fecha_vencimiento+'</td>'+
                                '<td><input type="hidden" name="array_ubicacion[]" value="'+ubicacion+'">'+ubicacion+'</td>'+
                                '<td><input type="hidden" name="arraypreciocompra[]" value="'+precio_compra+'">'+precio_compra+'</td>'+
                                '<td><input type="hidden" name="arrayprecioventa[]" value="'+precio_venta+'">'+precio_venta+'</td>'+
                                '<td>'+subtotal[cont]+'</td>'+                                
                                '<td><button type="button" class="btn btn-danger" onclick="eliminarProducto('+cont+')"><i class="fa-solid fa-trash"></i></button></td>'+
                              '</tr>';
                    $('#tabla-detalle').append(fila);  
                    limpiarCampos();
                    cont++;
                    disableButtons();

                    $('#sumas').html(sumas.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                    $('#iva').html(iva.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                    $('#total').html(total.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
                }else{
                    showModal('Precio de compra incorrecto', 'error');
                }
                
                
            }else{
                showModal('Valores incorrectos', 'error');
            }
            
            
        } else {
            showModal('Faltan campos por llenar', 'error');
        }
        
        
    }
    
    function eliminarProducto(id){
        
        sumas-=(subtotal[id]);
        var giva=document.getElementById('giva');
        if(giva.checked){
            iva = Number(((sumas/100)*impuesto).toFixed(2));
        }else{
            iva=0;
        }
        
        total=sumas+iva;
        $('#impuesto').val(iva);
        
        $('#fila'+id).remove();
        
        
        $('#sumas').html(sumas.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#iva').html(iva.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        $('#total').html(total.toFixed(2)+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;");
        disableButtons();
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
        $('#cantidad').val('');
        $('#precio_compra').val('');
        $('#precio_venta').val('');
        $('#codigo_lote').val('UNICO');
        $('#fecha_vencimiento').val(getFechaVencimiento());
        $('#ubicacion').val('');
    }

    function getFechaVencimiento() {
        let hoy = new Date();
        hoy.setFullYear(hoy.getFullYear() + 3);

        let year = hoy.getFullYear();
        let month = String(hoy.getMonth() + 1).padStart(2, '0');
        let day = String(hoy.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }
</script> -->

@endpush




