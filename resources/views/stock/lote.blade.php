@extends('template')

@section('title','Stock por lote')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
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
    });
    Toast.fire({
      icon: "success",
      title: message
    });
</script>
@endif

<div class="container-fluid px-4">

    <h1 class="mt-4">Stock por Lote</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Stock por Lote</li>
    </ol>

    <!-- FILTRO -->
    <form method="GET" action="{{ route('stocks.lote') }}">
        <div class="row mb-4">

            <div class="col-md-4">
                <label class="form-label">Sucursal:</label>

                @php
                    $selectedSucursal = request('sucursal_id') ?? ($defaultSucursal->id ?? null);
                @endphp

                <select name="sucursal_id" class="form-control">

                    <option value="todas" {{ $selectedSucursal == 'todas' ? 'selected' : '' }}>
                        Todas
                    </option>

                    @if($defaultSucursal)
                        <option value="{{ $defaultSucursal->id }}"
                            {{ $selectedSucursal == $defaultSucursal->id ? 'selected' : '' }}>
                            {{ $defaultSucursal->sucursal }} (Principal)
                        </option>
                    @endif

                    @foreach($otrasSucursales as $sucursal)
                        <option value="{{ $sucursal->id }}"
                            {{ $selectedSucursal == $sucursal->id ? 'selected' : '' }}>
                            {{ $sucursal->sucursal }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                </button>
            </div>

        </div>
    </form>

    <!-- TABLA -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla Stock por Lote
        </div>

        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>F. Vencimiento</th>
                        <th>Sucursal</th>
                        <th>Ubicación</th>
                        <th>Stock</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($lotes as $lote)
                    <tr>
                        <td>{{ $lote->producto_nombre }}</td>

                        <td>
                            
                                {{ $lote->codigo_lote }}
                            
                        </td>

                        <td>
                            @if($lote->fecha_vencimiento)
                                
                                    {{ $lote->fecha_vencimiento }}
                                
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $lote->sucursal }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info">
                                {{ $lote->ubicacion }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $lote->stock }}</strong>
                        </td>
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
        "order": [[0, "asc"]],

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
</script>
@endpush