@extends('template')

@section('title','stock producto')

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
                        <h1 class="mt-4">Stock</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
                            <li class="breadcrumb-item active">Stock por Producto</li>
                        </ol>
                    <form method="GET" action="{{ route('stocks.producto') }}">
                        <div class="row">
                            <div class="mb-4">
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

                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </form>
                       
                  
                        
                           <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Tabla Stock por Producto
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple"  class="table table-striped ">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Descripción</th>
                                            <th>Categoría</th> 
                                            <th>Ubicación</th>   
                                            <th>Stock</th>                                         
                                        </tr>
                                    </thead>
                                 
                                    <tbody>
                                        @foreach($productos as $producto)
                                        <tr>
                                            <td>{{$producto->codigo}}</td>
                                            <td>{{$producto->nombre}}</td>
                                            <td>
                                                @foreach($producto->categorias as $categoria)
                                                <div class='container'>
                                                    <div class='row'>
                                                        <span class="m-1 rounded-pill p-1 bg-secondary text-white text-center">{{$categoria->caracteristica->nombre}}</span>                                                   </div>
                                                </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                @foreach($producto->ubicaciones as $ubicacion)
                                                    <span class="badge bg-info">{{ $ubicacion }}</span>
                                                @endforeach
                                            </td>

                                            <td>
                                                {{ $producto->stock_total ?? 0 }}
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

