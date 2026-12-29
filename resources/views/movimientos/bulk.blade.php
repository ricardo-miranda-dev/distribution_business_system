@extends('template')

@section('title','Movimientos en Bulk')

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
        <h1 class="mt-4"> Registrar movimientos en Bulk</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('movimientos.index')}}">Movimientos</a></li>
            <li class="breadcrumb-item active">Registrar movimientos en Bulk</li>
        </ol>
        
        <form action="{{ route('movimientos.bulk.store')}}" method='post' >
            @csrf
            <div class="container mt-4">
                <div class="row gy-4">
                    <!-- Compra producto -->
                    <div class="col-md-8">
                        <div class="text-white p-1 bg-primary text-center">
                            Detalles del movimiento
                        </div>  
                        <div class="p-3 border border-3 border-primary">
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
                                
                                <div class="col-md-4 gy-4 d-none"> <!-- invisible -->
                                    <label for='cantidad' class="form-label">Lote:</label>
                                    <select id="lote_id" class="form-control"></select>
                                </div>
                                <div class="col-md-3 gy-4 " id="grupoUbicacionOrigen" name="grupoUbicacionOrigen">
                                    <label for='cantidad' class="form-label">Ubi.Origen:</label>
                                    <select name="ubicacion_origen" id="ubicacion_origen" class="form-control" >
                                        <option value="AUTO">Automático</option>
                                    </select>
                                </div>
                                <div class="col-md-3 gy-4" id="grupoStock" name="grupoStock">
                                    <label for='cantidad' class="form-label">En stock:</label>
                                    <input disabled type="text" id="stock" class="form-control">
                                    <input type="hidden" id="stock_total" value="0">
                                </div>
                                <div class="col-md-3 gy-4" id="grupoUbicacionDestino" name="grupoUbicacionDestino">
                                    <label for='cantidad' class="form-label">Ubi.Destino:</label>
                                    <input type="text" id="ubicacion_destino" name="ubicacion_destino" class="form-control">
                                </div>
                                <div class="col-md-3 gy-4">
                                    <label for='cantidad' class="form-label">Cantidad:</label>
                                    <input type="number" name="cantidad" id="cantidad" class="form-control" placeholder="">
                                </div>
                                <div class="col-md-12 gy-4">
                                    <label for='observacion' class="form-label">Observacion:</label>
                                    <input type="text" name="observacion" id="observacion" class="form-control" placeholder="">
                                </div>
                                
                                
                                
                                
                                <div class="col-mb-4 gy-4 text-end">
                                    <button id="btn-agregar" type="button" class="btn btn-primary">Agregar</button>
                                </div>
                                <!-- Tabla detalles de la compra -->
                                <div class="col-md-12 gy-4">
                                    <div class="table-responsive">
                                        <table id="tabla-detalle" class="table table-hover">
                                            <thead class="table-dark bg-primary text-white" >
                                                <tr>
                                                    <th>#</th>
                                                    <th>Transacción</th>
                                                    <th>Producto</th>
                                                    <th>Origen</th>
                                                    <th>Destino</th>
                                                    <th>Ubi.&nbsp;Origen</th>
                                                    <th>Ubi.&nbsp;Destino</th>
                                                    <th>Cantidad</th>
                                                    <th>Observación</th>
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
                                                </tr>
                                            </tbody>
                                            
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button id="cancelar" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelarModal">Cancelar Movimientos</button>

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
                                    <label for='comprobante_id' class="form-label">Tipo Transaccion:</label>
                                    <select name="tipo_transaccion" id="tipo_transaccion" onchange="configurarPantallaMovimiento()" class="form-control selectpicker" title="Seleccione">
                                        <option value="1">Ingreso</option>
                                        <option value="2">Egreso</option>
                                        <option value="3">Transferencia</option>
                                        <option value="4">Ajuste +</option>
                                        <option value="5">Ajuste -</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mb-2" id="grupoOrigen" name="grupoOrigen">
                                    <label class="form-label">Origen:</label>
                                    <select id="origen_id" name="origen_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                                        @foreach($sucursales as $s)
                                            <option value="{{$s->id}}">{{$s->sucursal}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12 mb-2" id="grupoDestino" name="grupoDestino">                                    
                                    <label class="form-label">Destino:</label>
                                    <select id="destino_id" name="destino_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                                        @foreach($sucursales as $s)
                                            <option value="{{$s->id}}">{{$s->sucursal}}</option>
                                        @endforeach
                                    </select>
                                </div>
                               
                               
                                
                                
                                
                                
                                
                                <input type="hidden" name="user_id" id="user_id"  value="{{auth()->user()->id}}">
                                
                                <div class="col-md-12 gy-4 text-center">
                                    <button id="guardar" type="submit" class="btn btn-primary">Procesar</button>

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
                ¿Seguro que deseas anular todos los movimientos?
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
<script>
    function configurarPantallaMovimiento()
    {
        let tipo = $('#tipo_transaccion').val();

        if(tipo == 1 || tipo == 4){ // Ingreso / Ajuste +

            $('#grupoOrigen').hide();
            $('#grupoUbicacionOrigen').hide();
            $('#grupoStock').hide();

            $('#grupoDestino').show();
            $('#grupoUbicacionDestino').show();
        }

        if(tipo == 2 || tipo == 5){ // Egreso / Ajuste -

            $('#grupoOrigen').show();
            $('#grupoUbicacionOrigen').show();
            $('#grupoStock').show();

            $('#grupoDestino').hide();
            $('#grupoUbicacionDestino').hide();
        }

        if(tipo == 3){ // Transferencia

            $('#grupoOrigen').show();
            $('#grupoUbicacionOrigen').show();
            $('#grupoStock').show();

            $('#grupoDestino').show();
            $('#grupoUbicacionDestino').show();
        }
    }
    
</script>
<script>
    $(document).ready(function(){

        $('#tipo_transaccion').change(
            configurarPantallaMovimiento
        );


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

            let tipo = $('#tipo_transaccion').val();
            let origen = $('#origen_id').val();
            let destino = $('#destino_id').val();

            if(!productoId)
                return;

            $.ajax({

                url: '/movimientos/producto-info-mov',

                method: 'GET',

                data:{

                    producto_id: productoId,
                    tipo_transaccion: tipo,
                    origen_id: origen,
                    destino_id: destino

                },

                success:function(res){

                    construirUbicacionOrigen(res);

                    construirUbicacionDestino(res);

                    cargarStock(res);

                }

            });

        });

        function construirUbicacionOrigen(res)
        {

            let select = $('#ubicacion_origen');

            select.empty();

            if(res.mostrar_origen){

                select.append(
                    `<option value="AUTO">
                        Automático
                    </option>`
                );

                res.ubicaciones.forEach(function(item){

                    select.append(`
                        <option
                            value="${item.ubicacion}"
                            data-stock="${item.stock}">
                                ${item.ubicacion} - ${item.stock}
                        </option>
                    `);

                });

            }

            $('#stock_total').val(res.stock_total);

            $('#stock').val(res.stock_total);

            $('#cantidad').val(res.stock_total);

            select.trigger('change');

        }

        function construirUbicacionDestino(res)
        {

            $('#ubicacion_destino').val(
                res.referenciales.join(',')
            );

        }

        function cargarStock(res)
        {

            $('#stock').val(res.stock_total);

            $('#cantidad').val(res.stock_total);

        }

        disableButtons();
//        
        $('#btn-agregar').click(function(){
            agregarMovimiento();           
        });

        
    }); 
    
    let cont =0;
    
    function disableButtons()
    {
        // let totalMovimientos =
        //     $('#tabla-detalle tbody tr')
        //         .not('#fila-placeholder')
        //         .length;

        if(cont === 0){

            $('#guardar').hide();
            $('#cancelar').hide();

        }else{

            $('#guardar').show();
            $('#cancelar').show();

        }
    }
      
    function limpiarFormularioMovimiento()
    {
        // Producto
        let selectProducto = $('#producto_id');

        selectProducto.selectpicker('val', '');
        selectProducto.selectpicker('refresh');

        // Ubicación origen
        $('#ubicacion_origen').empty();

        // Ubicación destino
        $('#ubicacion_destino').val('');

        // Stock
        $('#stock').val('');

        // Cantidad
        $('#cantidad').val('');

        // Observación
        $('#observacion').val('');

        // Si existe costo
        $('#costo').val('');

        // Ocultar nuevamente los datos dependientes
        $('#divUbicacionOrigen').hide();
        $('#divStock').hide();

        configurarPantallaMovimiento();
        // Dejar visible el destino solo si aplica
        //$('#producto_id').focus();
        //$('#producto_id').selectpicker('toggle');
    }

</script>
<script>
    $('#ubicacion_origen').change(function(){

        let opcion = $(this).find(':selected');

        let stock = 0;

        if($(this).val() === 'AUTO'){

            stock = parseFloat(
                $('#stock_total').val()
            );

        }else{

            stock = parseFloat(
                opcion.data('stock')
            ) || 0;

        }

        $('#stock').val(stock);

        $('#cantidad').val(stock);

    });

    // $('#ubicacion_destino').on('blur', function(){

    //     let valor = $(this).val().trim();

    //     if(valor === ''){
    //         return;
    //     }

    //     if(valor.includes(',')){

    //         Swal.fire({

    //             icon: 'warning',

    //             title: 'Seleccione una sola ubicación',

    //             text: 'Debe elegir únicamente una ubicación de destino.'

    //         });

            

    //     }
    //     $('#ubicacion_destino').focus();
    // });

    function validarUbicacionUnica(selector)
    {
        let campo = $(selector);

        let valor = campo.val().trim();

        if(valor === ''){
            return true;
        }

        if(valor.includes(',')){

            Swal.fire({

                icon: 'warning',

                title: 'Seleccione una sola ubicación',

                text: 'Debe elegir únicamente una ubicación.'

            });

            return false;
        }

        return true;
    }

    $('#ubicacion_destino').on('blur', function(){

        validarUbicacionUnica(this);

    });

    $('#cantidad').on('blur', function(){

        let tipo = parseInt($('#tipo_transaccion').val());

        if(tipo === 1 || tipo === 4){
            return;
        }

        let cantidad = parseFloat($(this).val()) || 0;

        let stock = parseFloat($('#stock').val()) || 0;

        if(cantidad <= 0){

            Swal.fire({

                icon:'warning',

                title:'Cantidad inválida'

            });

            $(this).val(stock);

            return;

        }

        if(cantidad > stock){

            Swal.fire({

                icon:'warning',

                title:'Stock insuficiente',

                text:'La cantidad supera el stock disponible.'

            });

            $(this).val(stock);

        }

    });

    function agregarMovimiento(){

        let tipo = $('#tipo_transaccion').val();
        let producto = $('#producto_id').val();
        // let prodText = $('#producto_id option:selected').text().split("-");
        // let productoTexto = prodText[1]+"("+prodText[0]+")";
        let texto = $('#producto_id option:selected').text();
        let pos = texto.indexOf('-');
        let codigo = texto.substring(0,pos).trim();
        let nombre = texto.substring(pos+1).trim();
        let productoTexto = nombre + " (" + codigo + ")";
        let origen = $('#origen_id').val();
        let origenTexto = $('#origen_id option:selected').text();
        let destino = $('#destino_id').val();
        let destinoTexto = $('#destino_id option:selected').text();
        let ubiOrigen = $('#ubicacion_origen').val();
        let ubiDestino = $('#ubicacion_destino').val();
        let cantidad = $('#cantidad').val();
        let observacion = $('#observacion').val();

        if(tipo == 1 || tipo == 4){
            origen = '';
            ubiOrigen = '';
        }

        if(tipo == 2 || tipo == 5){
            destino = '';
            ubiDestino = '';
        }

        let fila =
            `<tr id="fila${cont}">

            <td>${cont+1}</td>

            <td>

            <input
            type="hidden"
            name="array_tipo[]"
            value="${tipo}">

            ${$('#tipo_transaccion option:selected').text()}

            </td>

            <td>

            <input
            type="hidden"
            name="array_producto[]"
            value="${producto}">

            ${productoTexto}

            </td>

            <td>

            <input
            type="hidden"
            name="array_origen[]"
            value="${origen??''}">

            ${origenTexto??''}

            </td>

            <td>

            <input
            type="hidden"
            name="array_destino[]"
            value="${destino??''}">

            ${destinoTexto??''}

            </td>

            <td>

            <input
            type="hidden"
            name="array_ubicacion_origen[]"
            value="${ubiOrigen}">

            ${ubiOrigen}

            </td>

            <td>

            <input
            type="hidden"
            name="array_ubicacion_destino[]"
            value="${ubiDestino}">

            ${ubiDestino}

            </td>

            <td>

            <input
            type="hidden"
            name="array_cantidad[]"
            value="${cantidad}">

            ${cantidad}

            </td>

            <td>

            <input
            type="hidden"
            name="array_observacion[]"
            value="${observacion}">

            ${observacion}

            </td>

            <td>

            <button
            type="button"
            class="btn btn-danger"
            onclick="eliminarMovimiento(${cont})">

            <i class="fa-solid fa-trash"></i>

            </button>

            </td>

            </tr>`;

        $('#fila-placeholder').hide();

        $('#tabla-detalle').append(fila);

        cont++;

        limpiarFormularioMovimiento();

        disableButtons();

    }

    function eliminarMovimiento(id)
    {
        $('#fila' + id).remove();

        if($('#tabla-detalle tbody tr').not('#fila-placeholder').length === 0){

            $('#fila-placeholder').show();

        }

        disableButtons();
    }

    function cancelarMovimientos()
    {
        $('#tabla-detalle tbody').empty();

        $('#tabla-detalle tbody').append(`
            <tr id="fila-placeholder">
                <td colspan="10"></td>
            </tr>
        `);

        cont = 0;

        limpiarFormularioMovimiento();

        disableButtons();
    }

    $('#btncancelarVenta').click(cancelarMovimientos);

</script>

@endpush




