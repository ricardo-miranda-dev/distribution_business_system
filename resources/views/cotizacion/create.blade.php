@extends('template')

@section('title','Crear Cotizacion')

@push('css')

<style>
    #descripcion{
        resize: none;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="container-fluid px-4">
        <h1 class="mt-4"> Crear Cotización</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('cotizaciones.index')}}">Cotizaciones</a></li>
            <li class="breadcrumb-item active">Crear Cotización</li>
        </ol>
        
        <form action="{{ route('cotizaciones.store')}}" method='post' >
            @csrf
            <div class="container mt-4">
                <div class="row gy-4">
                    <!-- Compra producto -->
                    <div class="col-md-8">
                        <div class="text-white p-1 bg-secondary text-center">
                            Detalles de la cotización
                        </div>  
                        <div class="p-3 border border-3 border-secondary">
                            <div class="row">
                                <div class="col-md-12">
                                    <label for='producto_id' class="form-label">Producto:</label>
                                    <select name="producto_id" id="producto_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione el producto">
                                        @foreach ($productos as $item)
                                        <option value="{{$item->id}}">
                                            {{$item->codigo}} - {{$item->nombre}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-4 gy-4 invisible">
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
                                    <input type="text" id="precio_ven_imp" name="precio_ven_imp" class="form-control" step="0.1">
                                    <input type="hidden" name="precio_venta" id="precio_venta">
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
                                <div class="col-mb-4 gy-4 text-end">
                                    <button id="btn-agregar" type="button" class="btn btn-secondary">Agregar</button>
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
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Subtotal: </th>
                                                    <th class="text-end" ><span id="sumas"></span></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">IVA: </th>
                                                    <th class="text-end"><span id="iva"></span></th>
                                                    <th></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Total: </th>
                                                    <th class="text-end"><input type="hidden" name="total" value="0" id="inputTotal"><span id="total"></span></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button id="cancelar" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelarModal">Cancelar Cotización</button>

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
                                    <label for='cliente_id' class="form-label">Cliente:</label>
                                    <select name="cliente_id" id="cliente_id" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione" data-size="4" required>
                                        @foreach ($clientes as $item)
                                            <option value="{{$item->id}}">{{$item->razon_social}}</option>
                                        @endforeach                                                 
                                    </select>
                                    @error('cliente_id') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="mt-2 mb-2">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-dark"
                                        onclick="abrirModalCliente()"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                        Nuevo cliente
                                    </button>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='clasificacion' class="form-label">Clasificación:</label>
                                    <textarea required rows="2" name="clasificacion" id="clasificacion" class="form-control" ></textarea>
                                    @error('clasificacion') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='validez' class="form-label">Validez:</label>
                                    <input required type="date" name="validez" id="validez" class="form-control" >
                                    @error('validez') 
                                        <small class='text-danger'>{{ '*'.$message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for='comprobante_id' class="form-label">Tipo comprobante:</label>
                                    <select name="comprobante_id" id="comprobante_id" class="form-control" required >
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
                                    <input required type="text" name="numero_comprobante" id="numero_comprobante" class="form-control" value="{{$secuencial}}">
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
                ¿Seguro que deseas anular la cotización?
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
    window.open("{{ route('cotizaciones.pdf', session('cot_pdf_id')) }}", "_blank");
</script>
@endif
<script>
    $(document).ready(function(){

        $('#pvp-button').hide();
        $('#p2-button').hide();
        $('#p3-button').hide();
        
        $('form').on('keydown', function(e) {
            if (e.key === 'Enter' && !$(e.target).is('textarea')) {
                e.preventDefault();

                // Opcional: si estás en inputs de producto, agregar
                if ($(e.target).closest('#tabla-detalle, .col-md-8').length) {
                    $('#btn-agregar').click();
                }
            }
        });

        $('#producto_id').change(function () {

            let productoId = $(this).val();
            let sucursalId = $('select[name="sucursal_id"]').val();

            if (!productoId) return;

            // =========================
            // 1. LOTE UNICO (COTIZACIÓN)
            // =========================
            $.ajax({
                url: `/lotes/por-producto/${productoId}`,
                success: function (data) {

                    let lote = Array.isArray(data) ? data[0] : data;

                    let select = $('#lote_id');
                    select.empty();

                    select.append(`
                        <option value="${lote.id}">
                            ${lote.codigo_lote}
                        </option>
                    `);

                    //  Valores fijos para cotización
                    $('#ubicacion').val('N/A');

                    //$('#stock_lote').val(0);
                    //$('#stock_lote').val(lote.cantidad ?? 0);

                    select.val(lote.id);
                }
            });

            // =========================
            // 2. PRECIO DE VENTA
            // =========================
            $.ajax({
                url: `/ventas/producto-info/${productoId}`,
                data: { sucursal_id: sucursalId },
                success: function (res) {
                    $('#stock_lote').val(res.stock ?? 0);//nuevo stock

                    let precioPvp = parseFloat(res.precio ?? 0).toFixed(2);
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
        
        if(descuento == ''){
            descuento=0;
        }
        
        //Validaciones
        if (idProducto!=''&&cantidad!='') {
            if(parseInt(cantidad) > 0 && parseInt(cantidad)%1==0 && parseFloat(descuento) >= 0 && parseFloat(precioPvp) > 0){

                    subtotal[cont] = lineSubtotalConIva(cantidad, precioPvp, descuento);
                    const totales = recalcularDesdeArraySubtotales(subtotal);
                    sumas = totales.subtotalSinIva;
                    iva = totales.iva;
                    total = totales.total;

                    let precioVisible = precioSinIvaVisual(precioPvp);
                    let subtotalVisible = Number((subtotal[cont] / FACTOR_IVA).toFixed(2));

                    let fila='<tr id="fila'+cont+'">'+                  
                                '<td>'+(cont+1)+'</td>'+
                                '<td>'+
                                    '<input type="hidden" name="arrayidproducto[]" value="'+idProducto+'">'+
                                    '<input type="hidden" name="arrayidlote[]" value="'+$('#lote_id').val()+'">'+
                                    productoLote+
                                '</td>'+
                                '<td><input type="hidden" name="arraycantidad[]" value="'+cantidad+'">'+cantidad+'</td>'+
                                '<td>'+
                                    '<input type="hidden" name="arrayprecioventa[]" value="'+precioPvp+'">'+
                                    '<span title="PVP con IVA: $'+parseFloat(precioPvp).toFixed(2)+'">'+
                                        precioVisible.toFixed(2)+
                                    '</span>'+
                                '</td>'+
                                
                                '<td><input type="hidden" name="arraydescuento[]" value="'+descuento+'">'+descuento+'</td>'+
                                '<td>'+subtotalVisible+'</td>'+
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
                showModal('Valores incorrectos', 'error');
            }
            
            
        } else {
            showModal('Faltan campos por llenar', 'error');
        }
        
        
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
</script>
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

</script>

@endpush




