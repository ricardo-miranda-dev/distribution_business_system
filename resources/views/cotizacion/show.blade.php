@extends('template')

@section('title','Ver cotizacion')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" type="text/css" />
<style>

.swal-wide{
    overflow: visible !important;
}

.swal2-container{
    z-index: 99999 !important;
}

.bootstrap-select .dropdown-menu{
    z-index: 999999 !important;
}

</style>
@endpush

@section('content')
<div class="container-fluid px-4">
        <h1 class="mt-4"> Ver Cotizacion</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('cotizaciones.index')}}">Cotizaciones</a></li>
            <li class="breadcrumb-item active">Ver cotizacion</li>
        </ol>
        <div class="container w-100 border border-3 border-secondary rounded p-4 mt-3">
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-file"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Tipo de comprobante: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{$cotizacione->comprobante->tipo_comprobante}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Número de comprobante: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{$cotizacione->numero_comprobante}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-user-tie"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Cliente: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{$cotizacione->cliente->persona->razon_social}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Valido hasta: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{ \Carbon\Carbon::parse($cotizacione->validez)->format('d-m-Y')}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Registra: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{$cotizacione->user->name}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Fecha: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{ \Carbon\Carbon::parse($cotizacione->fecha_hora)->format('d-m-Y')}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Hora: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='{{ \Carbon\Carbon::parse($cotizacione->fecha_hora)->format('H:i')}} '>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fa-solid fa-percent"></i></span>
                    <input disabled type="text" class="form-control" name="" id="" placeholder="" value='Impuesto: '>
                    </div>
                </div>
                <div class="col-sm-8">                    
                    <input disabled type="text" class="form-control" name="input_impuesto" id="input_impuesto" placeholder="" value='{{ $cotizacione->impuesto}}'>
                </div>
            </div>
            <!-- <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-success" onclick="adicionarItem({{ $cotizacione->id }})">
                    <i class="fa-solid fa-plus"></i> Adicionar Item
                </button>
            </div> -->
            <div class="d-flex justify-content-end gap-2 mb-3">

                <button class="btn btn-primary"
                        onclick="cambiarCliente({{ $cotizacione->id }})">
                    <i class="fa-solid fa-user-pen"></i>
                    Cambiar Cliente
                </button>

                <button class="btn btn-success"
                        onclick="adicionarItem({{ $cotizacione->id }})">
                    <i class="fa-solid fa-plus"></i>
                    Adicionar Item
                </button>

            </div>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fa-solid fa-table me-1"></i>
                    Tabla detalle de la cotización
                </div>
                <div class="card-body table-responsive">
                    <table id="tabla-detalle" class="table table-striped">
                                            <thead class="table-dark bg-primary text-white" >
                                                <tr>                                                    
                                                    <th>Producto</th>
                                                    <th>Lote</th>
                                                    <th>Cantidad</th>                                                    
                                                    <th>Precio venta</th>
                                                    <th>Descuento</th>
                                                    <th>Subtotal</th>  
                                                    <th>Acciones</th>                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!--
                                                @foreach($cotizacione->productos as $item)
                                                @php
                                                    $lote = \App\Models\LoteProducto::find($item->pivot->lote_producto_id);
                                                @endphp
                                                <tr>                                                    
                                                    <td>{{$item->nombre}}</td>
                                                    <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
                                                    <td>{{$item->pivot->cantidad}}</td>
                                                    <td>{{$item->pivot->precio_venta}}</td>
                                                    <td>{{$item->pivot->descuento}}</td>
                                                    <td class='td-subtotal'>{{($item->pivot->cantidad)*($item->pivot->precio_venta)-($item->pivot->descuento)}}</td>
                                                     <td>
                                                         <div class="d-flex gap-2">

                                                            <button
                                                                class="btn btn-warning btn-sm"
                                                                onclick="editarItemCotizacion(
                                                                    {{ $cotizacione->id }},
                                                                    {{ $item->id }},
                                                                    {{ $item->pivot->lote_producto_id ?? 'null' }},
                                                                    {{ $item->pivot->cantidad }},
                                                                    {{ $item->pivot->precio_venta }},
                                                                    {{ $item->pivot->descuento }}
                                                                )"
                                                            >
                                                                <i class="fa-solid fa-pen"></i>
                                                            </button>

                                                            <button
                                                                class="btn btn-danger btn-sm"
                                                                onclick="eliminarItem(
                                                                    {{ $cotizacione->id }},
                                                                    {{ $item->id }},
                                                                    {{ $item->pivot->lote_producto_id ?? 'null' }}
                                                                )"
                                                            >
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>

                                                        </div>
                                                    </td>                                                
                                                </tr>
                                                @endforeach   -->
                                                
@foreach($cotizacione->productos as $item)
@php
    $lote      = \App\Models\LoteProducto::find($item->pivot->lote_producto_id);
    $pvp       = (float) $item->pivot->precio_venta;
    $cantidad  = (float) $item->pivot->cantidad;
    $descuento = (float) ($item->pivot->descuento ?? 0);

    $precioSinIva     = \App\Support\CalculoIva::precioSinIvaVisual($pvp);
    $subtotalSinIva   = \App\Support\CalculoIva::subtotalLineaSinIvaVisual($cantidad, $pvp, $descuento);
    $subtotalConIva   = \App\Support\CalculoIva::subtotalLineaConIva($cantidad, $pvp, $descuento);
@endphp
<tr>
    <td>{{ $item->nombre }}</td>
    <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
    <td>{{ $item->pivot->cantidad }}</td>
    <td>
        {{-- precio sin IVA con tooltip que muestra PVP con IVA --}}
        <span
            title="PVP con IVA: ${{ number_format($pvp, 2) }}"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            style="cursor:help; border-bottom: 1px dotted #666;"
        >
            {{ number_format($precioSinIva, 2) }}
        </span>
    </td>
    <td>{{ $item->pivot->descuento }}</td>
    <td class="td-subtotal" data-subtotal-con-iva="{{ $subtotalConIva }}">
        {{ number_format($subtotalSinIva, 2) }}
    </td>
    <td>
                                                         <div class="d-flex gap-2">

                                                            <button
                                                                class="btn btn-warning btn-sm"
                                                                onclick="editarItemCotizacion(
                                                                    {{ $cotizacione->id }},
                                                                    {{ $item->id }},
                                                                    {{ $item->pivot->lote_producto_id ?? 'null' }},
                                                                    {{ $item->pivot->cantidad }},
                                                                    {{ $item->pivot->precio_venta }},
                                                                    {{ $item->pivot->descuento }}
                                                                )"
                                                            >
                                                                <i class="fa-solid fa-pen"></i>
                                                            </button>

                                                            <button
                                                                class="btn btn-danger btn-sm"
                                                                onclick="eliminarItem(
                                                                    {{ $cotizacione->id }},
                                                                    {{ $item->id }},
                                                                    {{ $item->pivot->lote_producto_id ?? 'null' }}
                                                                )"
                                                            >
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>

                                                        </div>
                                                    </td>                                                
                                                </tr>
                                            @endforeach      
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Subtotal: </th>
                                                    <th class="text" ><span id="sumas"></span></th>
                                                    
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">IVA: </th>
                                                    <th class="text"><span id="iva"></span></th>
                                                    
                                                </tr>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th class="text-end">Total: </th>
                                                    <th class="text"><input type="hidden" name="total" value="0" id="inputTotal"><span id="total"></span></th>
                                                    
                                                </tr>
                                            </tfoot>
                                        </table>
                </div>
            </div>
            
        </div>    
</div>

@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2" ></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<!-- <script>
    let filasSubtotal = document.getElementsByClassName('td-subtotal');
    let  cont = 0;
    let impuesto = $('#input_impuesto').val();
    let total =
    $(document).ready(function(){
        for(let i =0; i <filasSubtotal.length;i++){
            cont+= parseFloat(filasSubtotal[i].innerHTML);
        }
        let total = parseFloat(cont) + parseFloat(impuesto);
        $('#sumas').html(cont);
        $('#iva').html(impuesto);
        $('#total').html(total);
    });
    
</script> -->

<script>
$(document).ready(function () {

    // Activar tooltips Bootstrap
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Recalcular totales desde los subtotales con IVA almacenados en data-subtotal-con-iva
    let lineasConIva = [];

    $('.td-subtotal').each(function () {
        let val = parseFloat($(this).data('subtotal-con-iva')) || 0;
        lineasConIva.push(val);
    });

    if (lineasConIva.length === 0) return;

    // Mismo algoritmo que el resto del sistema
    let totalConIva   = lineasConIva.reduce((a, b) => a + b, 0);
    let FACTOR_IVA    = 1.15; // ajusta si usas otro % en CalculoIva
    let subtotalSinIva = totalConIva / FACTOR_IVA;
    let iva           = totalConIva - subtotalSinIva;

    $('#sumas').html(subtotalSinIva.toFixed(2));
    $('#iva').html(iva.toFixed(2));
    $('#total').html(totalConIva.toFixed(2));
});
</script>
<script>

async function editarItemCotizacion(
    cotizacionId,
    productoId,
    loteId,
    cantidad,
    precio,
    descuento
){

    let impuesto = parseFloat($('#input_impuesto').val()) || 0;

    // porcentaje iva
    let porcentajeIVA = 15;

    // precio con iva inicial
    let precioConIVA = parseFloat(precio);                          // precio ya ES el PVP
    let precioSinIVA = precioConIVA / (1 + (porcentajeIVA / 100)); 

    const { value: formValues } = await Swal.fire({

        title: 'Editar item',

        html: `

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-12 text-start">
                <label><strong>Cantidad</strong></label>
            </div>

            <div class="col-12">
                <input
                    id="swal-cantidad"
                    class="swal2-input"
                    type="number"
                    value="${cantidad}"
                    style="width:100%; margin:0;"
                >
            </div>

        </div>

        <div class="row mb-2">

            <div class="col-12 text-start">
                <label><strong>Precio sin IVA</strong></label>
            </div>

            <div class="col-12">
                <input
                    id="swal-precio"
                    class="swal2-input"
                    type="number"
                    step="0.01"
                    value="${precioSinIVA.toFixed(4)}"
                    style="width:100%; margin:0;"
                >
            </div>

        </div>

        <div class="row mb-2">

            <div class="col-12 text-start">
                <label><strong>Precio con IVA</strong></label>
            </div>

            <div class="col-12">
                <input
                    id="swal-precio-iva"
                    class="swal2-input"
                    type="number"
                    step="0.01"
                    value="${precioConIVA.toFixed(2)}"
                    style="width:100%; margin:0;"
                >
            </div>

        </div>

        <div class="row mb-2">

            <div class="col-12 text-start">
                <label><strong>Descuento</strong></label>
            </div>

            <div class="col-12">
                <input
                    id="swal-descuento"
                    class="swal2-input"
                    type="number"
                    step="0.01"
                    value="${descuento}"
                    style="width:100%; margin:0;"
                >
            </div>

        </div>

    </div>

`,

        didOpen: () => {

            const inputSinIVA = document.getElementById('swal-precio');
            const inputConIVA = document.getElementById('swal-precio-iva');

            // SIN IVA -> CON IVA
            inputSinIVA.addEventListener('input', () => {

                let valor = parseFloat(inputSinIVA.value) || 0;

                let conIVA = valor * (1 + (porcentajeIVA / 100));

                inputConIVA.value = conIVA.toFixed(2);

            });

            // CON IVA -> SIN IVA
            inputConIVA.addEventListener('input', () => {

                let valor = parseFloat(inputConIVA.value) || 0;

                let sinIVA = valor / (1 + (porcentajeIVA / 100));

                inputSinIVA.value = sinIVA.toFixed(2);

            });

        },

        focusConfirm: false,

        showCancelButton: true,

        confirmButtonText: 'Actualizar',

        preConfirm: () => {
            return {
                cantidad: document.getElementById('swal-cantidad').value,
                precio: document.getElementById('swal-precio-iva').value, //PVP con IVA
                descuento: document.getElementById('swal-descuento').value
            }
        }

    });

    if (!formValues) {
        return;
    }

    fetch(`/cotizaciones/item/editar`, {

        method: 'POST',

        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },

        body: JSON.stringify({

            cotizacion_id: cotizacionId,
            producto_id: productoId,
            lote_producto_id: loteId,

            cantidad: formValues.cantidad,
            precio_venta: formValues.precio,
            descuento: formValues.descuento

        })

    })
    .then(res => res.json())

    .then(data => {

        if(data.success){

            Swal.fire({
                icon: 'success',
                title: 'Actualizado',
                text: data.message
            }).then(() => {

                location.reload();

            });

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });

        }

    })

    .catch(error => {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error interno'
        });

    });

}

async function eliminarItem(cotizacionId, productoId, loteProductoId)
{
    const confirmacion = await Swal.fire({
        title: 'Eliminar item',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí eliminar',
        cancelButtonText: 'Cancelar'
    });

    if (!confirmacion.isConfirmed) {
        return;
    }

    $.ajax({

        url: "{{ route('cotizaciones.eliminar-item') }}",

        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            cotizacion_id: cotizacionId,
            producto_id: productoId,
            lote_producto_id: loteProductoId
        },

        success: function(response){

            if(response.success){

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });

                setTimeout(() => {
                    location.reload();
                }, 1500);

            }else{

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
                title: 'Error',
                text: 'Ocurrió un error inesperado'
            });
        }
    });
}
</script>
<script>
function adicionarItem(cotizacionId)
{
    $.get('/cotizaciones/productos-disponibles', function(productos){

        let optionsProductos = '<option value="">Seleccione</option>';

        productos.forEach(p => {
            optionsProductos += `
                <option value="${p.id}">
                    ${p.codigo} - ${p.nombre}
                </option>
            `;
        });

        Swal.fire({
            title: 'Adicionar Item',
            width: 800,
            html: `
                <div class="container-fluid text-start">

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Producto</label>
                            <select id="swal_producto" class="form-control selectpicker show-tick" data-live-search="true" title="Seleccione el producto">
                                ${optionsProductos}
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Lote</label>
                            <select id="swal_lote" class="form-select"></select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Ubicación</label>
                            <input type="text" id="swal_ubicacion"
                                   class="form-control" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stock</label>
                            <input type="text" id="swal_stock"
                                   class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row mb-3">

                        <div class="col-md-4">
                            <label class="form-label">Cantidad</label>
                            <input type="number" id="swal_cantidad"
                                   class="form-control" min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Precio SIN IVA</label>
                            <input type="number" step="0.0001"
                                   id="swal_precio"
                                   class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Precio CON IVA</label>
                            <input type="number" step="0.01"
                                   id="swal_precio_imp"
                                   class="form-control">
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Descuento</label>
                            <input type="number" step="0.01"
                                   id="swal_descuento"
                                   class="form-control"
                                   value="0">
                        </div>
                    </div>

                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            cancelButtonText: 'Cancelar',

            didOpen: () => {

                $('#swal_producto').selectpicker();

                //$('#swal_producto').selectpicker('refresh');

                // =========================
                // PRODUCTO CHANGE
                // =========================

                /* $('#swal_producto').change(function(){

                    let productoId = $(this).val();

                    

                    if(!productoId) return;

                    // =====================
                    // LOTES
                    // =====================

                    $.get(`/lotes/por-producto/${productoId}`, function(data){

                        let lote = Array.isArray(data)
                            ? data[0]
                            : data;

                        $('#swal_lote').html(`
                            <option value="${lote.id}">
                                ${lote.codigo_lote}
                            </option>
                        `);

                        $('#swal_ubicacion').val('N/A');
                        //$('#swal_stock').val(0);

                    });

                    // =====================
                    // PRECIO
                    // =====================
                    

                    $.get(`/ventas/producto-info/${productoId}`, function(res){

                        $('#swal_stock').val(res.stock ?? 0);//nuevo stock

                        let precioConIVA = parseFloat(res.precio ?? 0);

                        $('#swal_precio_imp')
                            .val(precioConIVA.toFixed(2));

                        let base = precioConIVA / 1.15;

                        $('#swal_precio')
                            .val(base.toFixed(4));

                    });

                }); */
                $(document).on('changed.bs.select', '#swal_producto', function () {

                    let productoId = $(this).val();

                    if(!productoId) return;

                    let sucursalId = {{ $cotizacione->sucursal_id }};

                    // =====================
                    // LOTES
                    // =====================

                    $.get(`/lotes/por-producto/${productoId}`, function(data){

                        let lote = Array.isArray(data)
                            ? data[0]
                            : data;

                        $('#swal_lote').html(`
                            <option value="${lote.id}">
                                ${lote.codigo_lote}
                            </option>
                        `);

                        $('#swal_ubicacion').val('N/A');

                    });

                    // =====================
                    // STOCK + PRECIO
                    // =====================

                    $.ajax({

                        url: `/ventas/producto-info/${productoId}`,

                        data: {
                            sucursal_id: sucursalId
                        },

                        success: function(res){

                            $('#swal_stock').val(res.stock ?? 0);

                            let precioConIVA = parseFloat(res.precio ?? 0);

                            $('#swal_precio_imp')
                                .val(precioConIVA.toFixed(2));

                            let base = precioConIVA / 1.15;

                            $('#swal_precio')
                                .val(base.toFixed(4));
                        }
                    });

                });

                // =========================
                // SIN IVA -> CON IVA
                // =========================

                $('#swal_precio').on('input', function(){

                    let base = parseFloat($(this).val());

                    if(isNaN(base)){
                        $('#swal_precio_imp').val('');
                        return;
                    }

                    let conIVA = base * 1.15;

                    $('#swal_precio_imp')
                        .val(conIVA.toFixed(2));
                });

                // =========================
                // CON IVA -> SIN IVA
                // =========================

                $('#swal_precio_imp').on('input', function(){

                    let conIVA = parseFloat($(this).val());

                    if(isNaN(conIVA)){
                        $('#swal_precio').val('');
                        return;
                    }

                    let base = conIVA / 1.15;

                    $('#swal_precio')
                        .val(base.toFixed(4));
                });
            },

            preConfirm: () => {
                return {
                    producto_id: $('#swal_producto').val(),
                    lote_producto_id: $('#swal_lote').val(),
                    cantidad: $('#swal_cantidad').val(),
                    precio_venta: $('#swal_precio_imp').val(),  // ✅ PVP con IVA
                    descuento: $('#swal_descuento').val()
                };
            }

        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({

                    url: `/cotizaciones/${cotizacionId}/adicionar-item`,
                    method: 'POST',

                    data: {
                        ...result.value,
                        _token: '{{ csrf_token() }}'
                    },

                    success: function(res){

                        Swal.fire({
                            icon: 'success',
                            title: 'Item agregado',
                            timer: 1200,
                            showConfirmButton: false
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 1200);
                    },

                    error: function(xhr){

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message ??
                                  'No se pudo agregar'
                        });
                    }

                });

            }

        });

    });
}
</script>
<script>

function cambiarCliente(cotizacionId)
{
    $.get('/clientes/listado', function(clientes){

        let options = '';

        clientes.forEach(cliente => {

            options += `
                <option value="${cliente.id}">
                    ${cliente.razon_social}
                </option>
            `;
        });

        Swal.fire({

            title: 'Cambiar cliente',
            
            width: 700,

            heightAuto: false,

            customClass: {
                popup: 'swal-wide'
            },

            html: `

                <div class="container-fluid text-start">

                    <div class="row">

                        <div class="col-md-12">

                            <label class="form-label mb-2">
                                Cliente
                            </label>

                            <select id="swal_cliente_id"
                                    class="form-control selectpicker show-tick" 
                                    data-live-search="true"
                                    data-size="5"
                                    title="Seleccione cliente">

                                ${options}

                            </select>

                        </div>

                    </div>
                    
                <div class="row" style="height:250px;"></div>
                </div>

            `,

            showCancelButton: true,

            confirmButtonText: 'Actualizar',

            cancelButtonText: 'Cancelar',

            didOpen: () => {

                $('#swal_cliente_id')
                    .selectpicker();

                $('#swal_cliente_id')
                    .selectpicker('refresh');

            },

            preConfirm: () => {

                let clienteId =
                    $('#swal_cliente_id').val();

                if(!clienteId){

                    Swal.showValidationMessage(
                        'Seleccione un cliente'
                    );

                    return false;
                }

                return {
                    cliente_id: clienteId
                };
            }

        }).then((result) => {

            if(result.isConfirmed){

                $.ajax({

                    url: `/cotizaciones/${cotizacionId}/cambiar-cliente`,

                    method: 'POST',

                    data: {

                        _token: '{{ csrf_token() }}',

                        cliente_id: result.value.cliente_id

                    },

                    success: function(response){

                        if(response.success){

                            Swal.fire({

                                icon: 'success',

                                title: 'Cliente actualizado',

                                timer: 1200,

                                showConfirmButton: false

                            });

                            setTimeout(() => {

                                location.reload();

                            }, 1200);

                        }else{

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

                            title: 'Error',

                            text: 'No se pudo actualizar'

                        });

                    }

                });

            }

        });

    });
}

</script>
@endpush

