@extends('template')

@section('title','Movimientos')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" type="text/css" /> -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style>
    /* #datatablesSimple thead th {
        background-color: #212529 !important;
        color: #fff !important;
    } */
    #datatablesSimple thead th {
        background-color: #0d6efd !important;
        color: #fff !important;
    }
    #datatablesSimple tbody tr:hover {
        background-color: #000000 !important;
        color: #fff !important;
    }
</style>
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

    <h1 class="mt-4">
        Movimientos
    </h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Movimientos</li>
    </ol>

    <div class="mb-4">
        <a href="{{route('movimientos.create')}}">
            <button type="button" class="btn btn-primary">Registrar Movimientos</button>
        </a>
    </div>
    <!-- FILTROS -->
    <div class="container w-100 border border-3 border-primary rounded p-4 mt-3">
        <form method="GET" action="{{ route('movimientos.index') }}">
        <div class="row g-3">

            <!-- Producto -->
            <div class="col-md-3">
                <label class="form-label">Producto:</label>
                <select name="producto_id" class="form-control selectpicker" data-live-search="true">
                    <option value="">Todos</option>
                    @foreach($productos as $item)
                        <option value="{{$item->id}}" {{ request('producto_id') == $item->id ? 'selected' : '' }}>
                            {{$item->codigo.'-'.$item->nombre}}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Lote -->
            <div class="col-md-3">
                <label class="form-label">Lote:</label>
                <select name="lote_producto_id" class="form-control selectpicker" data-live-search="true">
                    <option value="">Todos</option>
                    @foreach($lotes as $lote)
                        <option value="{{$lote->id}}" {{ request('lote_producto_id') == $lote->id ? 'selected' : '' }}>
                            {{$lote->codigo_lote}}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tipo -->
            <div class="col-md-2">
                <label class="form-label">Tipo:</label>
                <select name="tipo_transaccion" class="form-control">
                    <option value="">Todos</option>
                    <option value="1" {{ request('tipo_transaccion') == 1 ? 'selected' : '' }}>Ingreso</option>
                    <option value="2" {{ request('tipo_transaccion') == 2 ? 'selected' : '' }}>Egreso</option>
                    <option value="3" {{ request('tipo_transaccion') == 3 ? 'selected' : '' }}>Transferencia</option>
                    <option value="4" {{ request('tipo_transaccion') == 4 ? 'selected' : '' }}>Ajuste +</option>
                    <option value="5" {{ request('tipo_transaccion') == 5 ? 'selected' : '' }}>Ajuste -</option>
                </select>
            </div>

            <!-- Origen -->
            <div class="col-md-2">
                <label class="form-label">Origen:</label>
                <select name="bodega_origen_id" class="form-control">
                    <option value="">Todas</option>
                    @foreach($sucursales as $s)
                        <option value="{{$s->id}}" {{ request('bodega_origen_id') == $s->id ? 'selected' : '' }}>
                            {{$s->sucursal}}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Destino -->
            <div class="col-md-2">
                <label class="form-label">Destino:</label>
                <select name="bodega_destino_id" class="form-control">
                    <option value="">Todas</option>
                    @foreach($sucursales as $s)
                        <option value="{{$s->id}}" {{ request('bodega_destino_id') == $s->id ? 'selected' : '' }}>
                            {{$s->sucursal}}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Fechas -->
            <div class="col-md-2">
                <label class="form-label">Desde:</label>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label">Hasta:</label>
                <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" class="form-control">
            </div>
                <!-- BOTONES -->
                <div class="col-md-12 text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                    </button>

                    <a href="{{route('movimientos.index')}}" class="btn btn-secondary">
                        Limpiar
                    </a>
                </div>

            </div>
        </form>
    </div>   

    <!-- TABLA -->
    <div class="container mt-4">
        <div class="table-responsive">
            <table  id="datatablesSimple" class="table table-dark table-hover">
            <!-- <table  id="datatablesSimple" class="table table-hover"> -->

                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Costo</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kardex as $item)
                    <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->producto->nombre ?? '-'}}</td>
                        <td>{{$item->lote->codigo_lote ?? '-'}}</td>
                        <td>
                            <span style="cursor: help;" data-bs-toggle="tooltip"  data-bs-placement="bottom"
                                title="{{ $item->observacion }}">
                            @switch($item->tipo_transaccion)
                                @case(1)
                                    Ingreso
                                    @break
                                @case(2)
                                    Egreso
                                    @break
                                @case(3)
                                    Transferencia
                                    @break
                                @case(4)
                                    Ajuste +
                                    @break
                                @case(5)
                                    Ajuste -
                                    @break
                                @default
                                    -
                            @endswitch
                            </span>
                        </td>
                        <td>{{$item->cantidad}}</td>
                        <td>{{ $item->sucursalOrigen->sucursal ?? '-' }}</td>
                        <td>{{ $item->sucursalDestino->sucursal ?? '-' }}</td>
                        <td>{{$item->costo}}</td>
                        <td>{{$item->created_at}}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
});
$(document).ready(function () {
    $('.selectpicker').selectpicker();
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
        "order": [[0, "desc"]],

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
        },
        initComplete: function () {
            $(this.api().table().container())
                .find('thead th')
                .css({
                    'background-color': '#0d6efd',
                    'color': '#fff'
                });
        }

    });
});
</script>
@endpush