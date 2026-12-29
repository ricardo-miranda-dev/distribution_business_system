@extends('template')

@section('title','Lista de Precios')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: "{{ session('success') }}",
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Lista de Precios</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Lista de Precios</li>
    </ol>

   

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Lista de Precios
        </div>

        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>PVP</th>
                        <th>P2</th>
                        <th>P3</th>
                        <th>Actualización</th>
                        <th>Usuario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($productos as $producto)
                        @php
                            $precio = $producto->precioActual;
                        @endphp

                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>

                            <td>{{ $precio->pvp ?? 0 }}</td>
                            <td>{{ $precio->p2 ?? 0 }}</td>
                            <td>{{ $precio->p3 ?? 0 }}</td>

                             <td>
                                {{ $precio?->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                {{ $precio?->usuario->name ?? '-' }}
                            </td>

                            <td>
                                <a href="{{ route('precioproductos.edit', $producto->id) }}" 
                                class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-pen"></i>&nbsp;Actualizar
                                </a>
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
</script>
@endpush