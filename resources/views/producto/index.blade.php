@extends('template')

@section('title','productos')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" type="text/css" /> -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<!-- <style>
    table.dataTable {
    width: 100% !important;
    }

    table.dataTable td {
        white-space: nowrap;
    }

    .btn-group {
        display: flex;
        flex-wrap: nowrap;
    }
</style> -->
 @endpush

@section('content')
@if(session('success'))
<script>
    let message = "{{session('success')}}";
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
    Toast.fire({
      icon: "success",
      title: message
    });
</script>
@endif
<div class="container-fluid px-4">
                        <h1 class="mt-4">Productos</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
                            <li class="breadcrumb-item active">Productos</li>
                        </ol>
                        <!-- @can('crear-producto')
                        <div class="mb-4">
                            <a href="{{route('productos.create')}}">
                                <button type="button" class="btn btn-primary">Añadir nuevo registro</button>
                            </a>
                        </div>
                        @endcan  -->
                        @can('crear-producto')
                        <div class="mb-4">
                            <a href="{{ route('productos.create') }}" target="_blank">
                                <button type="button" class="btn btn-primary">
                                    Añadir nuevo registro
                                </button>
                            </a>
                        </div>
                        @endcan
                        
                           <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Tabla Productos
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple"  class="table table-striped ">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <th>Ubicación</th> 
                                            <th>Ubi.Referencial</th>                                       
                                            <th>Marca</th>
                                            <th>Presentación</th>
                                            <th>Categorias</th>
                                            <th>Estado</th> 
                                            <th>Acción</th>                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($productos as $producto)
                                        <tr>
                                            <td>{{$producto->codigo}}</td>
                                            <td>{{$producto->nombre}}</td>    
                                            <td>
                                                @foreach($ubicacionesP[$producto->id] ?? [] as $ubicacion)
                                                    <span class="badge bg-info">{{ $ubicacion }}</span>
                                                @endforeach
                                                
                                                @if($ubicacionesP[$producto->id] ?? [])
                                                @php
                                                    $ubicaciones = collect($ubicacionesP[$producto->id])
                                                                    ->unique()
                                                                    ->values()
                                                                    ->toArray();

                                                    $texto = implode(',', $ubicaciones);
                                                @endphp
                                                <a  href="#" 
                                                class="text-primary btn-posiciones"
                                                data-producto="{{ $producto->id }}">
                                                    <i class="fa-solid fa-file-import"></i>
                                                </a>
                                                
                                                <input type="hidden" id="POS_{{$producto->id}}" value="{{$texto}}">
                                                @endif
                                            </td> 
                                            <td>
                                                @php
                                                    $ubiRef = explode(",",$producto->ubicacion);
                                                @endphp
                                                @foreach($ubiRef ?? [] as $ubiR)
                                                    <span class="badge bg-info">{{ $ubiR }}</span>
                                                @endforeach
                                                <!-- <span class="badge bg-info">{{ $producto->ubicacion }}</span>   -->
                                            </td>                                          
                                            <td>{{$producto->marca->caracteristica->nombre}}</td>
                                            <td>{{$producto->presentacione->caracteristica->nombre}}</td>
                                            <td>
                                                @foreach($producto->categorias as $categoria)
                                                    <span class="m-1 rounded-pill p-1 px-2 bg-secondary text-white d-inline-block">
                                                        {{$categoria->caracteristica->nombre}}
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td>
                                                @if($producto->estado==1)
                                                <span class="fw-bolder p-1 rounded bg-primary text-white text-center">Activo</span>
                                                @else
                                                 <span class="fw-bolder p-1 rounded bg-danger text-white text-center">Eliminado</span>
                                                @endif 
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                    <!-- @can('editar-producto')
                                                    <form action="{{route('productos.edit',['producto' =>$producto])}}" method="get">
                                                        @csrf
                                                        <button type="submit" class="btn btn-info">Editar</button>                                                        
                                                    </form>
                                                    @endcan -->
                                                    @can('editar-producto')
                                                        <a href="{{ route('productos.edit', ['producto' => $producto]) }}" 
                                                        target="_blank" 
                                                        class="btn btn-info">
                                                        Editar
                                                        </a>
                                                    @endcan
                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary btn-ver-producto"

                                                        data-bs-toggle="modal"
                                                        data-bs-target="#verProductoModal"

                                                        data-codigo="{{ $producto->codigo }}"
                                                        data-nombre="{{ $producto->nombre }}"
                                                        data-descripcion="{{ $producto->descripcion }}"
                                                        data-fecha="{{ $producto->fecha_vencimiento }}"
                                                        data-stock="{{ $producto->stock }}"
                                                        data-regsan="{{ $producto->regsan }}"
                                                        data-img="{{ $producto->img_path }}"
                                                    >
                                                        Ver
                                                    </button>
                                                    @can('eliminar-producto')
@if($producto->estado==1)

<button
    type="button"
    class="btn btn-danger btn-accion-producto"

    data-bs-toggle="modal"
    data-bs-target="#confirmModal"

    data-id="{{$producto->id}}"
    data-estado="{{$producto->estado}}"
>
    Eliminar
</button>

@else

<button
    type="button"
    class="btn btn-primary btn-accion-producto"

    data-bs-toggle="modal"
    data-bs-target="#confirmModal"

    data-id="{{$producto->id}}"
    data-estado="{{$producto->estado}}"
>
    Restaurar
</button>

@endif
                                                    @endcan
                                              </div>
                                            </td>
                                        </tr>

                                        
                                        
                                        
                                          @endforeach
                                    </tbody>
                                    
                                </table>
<div class="modal fade"
     id="confirmModal"
     tabindex="-1"
     aria-labelledby="exampleModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h1 class="modal-title fs-5" id="exampleModalLabel">
                    Mensaje de confirmación
                </h1>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body"
                 id="confirmModalBody">
            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cerrar
                </button>

                <form id="confirmModalForm"
                      method="post">

                    @method('DELETE')
                    @csrf

                    <button type="submit"
                            id="confirmModalButton"
                            class="btn btn-danger">
                        Confirmar
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
<div class="modal fade" id="verProductoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    Detalles del producto
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="row mb-3">
                    <label>
                        <span class="fw-bolder">Descripción:</span>

                        <span id="modal_descripcion"></span>
                    </label>
                </div>

                <div class="row mb-3">
                    <label>
                        <span class="fw-bolder">Fecha de vencimiento:</span>

                        <span id="modal_fecha"></span>
                    </label>
                </div>

                <div class="row mb-3">
                    <label>
                        <span class="fw-bolder">Stock:</span>

                        <span id="modal_stock"></span>
                    </label>
                </div>

                <div class="row mb-3">
                    <label>
                        <span class="fw-bolder">Registro Sanitario:</span>

                        <span id="modal_regsan"></span>
                    </label>
                </div>

                <div class="row mb-3">

                    <label class="fw-bolder">
                        Imagen:
                    </label>

                    <div>

                        <img
                            id="modal_imagen"
                            src=""
                            alt=""
                            class="img-fluid border border-4 rounded"
                            style="display:none;"
                        >

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cerrar
                </button>

            </div>

        </div>

    </div>

</div>
                            </div>
                        </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2" ></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script> -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#datatablesSimple').DataTable({

        // CONFIGURACIÓN REAL
        "lengthMenu": [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Todos"]
        ],

        scrollX: true,
        autoWidth: false,
        responsive: true,
        "autoWidth": false,
        "responsive": true,
        "order": [[1, "asc"]],

        // TEXTOS
        "language": {
            "lengthMenu": "Mostrar _MENU_ registros",
            "zeroRecords": "No se encontraron resultados",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "infoEmpty": "Sin registros",
            "infoFiltered": "(filtrado de _MAX_ registros totales)",
            "search": "Buscar:",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        }

    });
});
$(document).on('click', '.btn-ver-producto', function () {

    $('#modal_descripcion').text(
        $(this).data('descripcion')
    );

    let fecha = $(this).data('fecha');

    $('#modal_fecha').text(
        fecha ? fecha : 'No tiene'
    );

    $('#modal_stock').text(
        $(this).data('stock')
    );

    $('#modal_regsan').text(
        $(this).data('regsan')
    );

    let imagen = $(this).data('img');

    if (imagen && imagen !== '') {

        $('#modal_imagen')
            .attr(
                'src',
                "{{ asset('storage/productos') }}/" + imagen
            )
            .show();

    } else {

        $('#modal_imagen')
            .hide();
    }

});

$(document).on('click', '.btn-accion-producto', function () {

    let id = $(this).data('id');
    let estado = $(this).data('estado');

    let action =
        "{{ url('productos') }}/" + id;

    $('#confirmModalForm')
        .attr('action', action);

    if (estado == 1) {

        $('#confirmModalBody')
            .text(
                '¿Seguro que quieres eliminar este producto?'
            );

        $('#confirmModalButton')
            .removeClass('btn-primary')
            .addClass('btn-danger');

    } else {

        $('#confirmModalBody')
            .text(
                '¿Seguro que quieres restaurar este producto?'
            );

        $('#confirmModalButton')
            .removeClass('btn-danger')
            .addClass('btn-primary');
    }

});
$(document).on('click', '.btn-posiciones', function (e) {

    e.preventDefault();

    let productoId = $(this).data('producto');

    let posiciones = $('#POS_' + productoId).val();

    $.ajax({
        url: '/kardex/guardar-ubicaciones-referenciales',
        type: 'POST',
        data: {
            producto_id: productoId,
            ubicaciones: posiciones,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {

            Swal.fire({
                icon: 'success',
                title: 'Ubicaciones actualizadas',
                text: response.message
            });

        },
        error: function (xhr) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message ?? 'No fue posible guardar'
            });

        }
    });

});
</script>
@endpush


