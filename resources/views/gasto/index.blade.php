@extends('template')

@section('title','Gastos')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" />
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

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: "{{ session('error') }}"
    });
</script>
@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Gastos</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Gastos</li>
    </ol>

    <!-- BOTÓN -->
    <div class="mb-4">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalGasto">
            Registrar Gasto
        </button>
    </div>

    <!-- TABLA -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Historial de Gastos
        </div>

        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Fecha</th>
                        <th>Descripción</th>
                        <th>Monto</th>
                        <th>Usuario</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->id }}</td>
                        <td>{{ $gasto->sucursal->sucursal ?? '-' }}</td>
                        <td>{{ $gasto->created_at }}</td>
                        <td>{{ $gasto->descripcion }}</td>
                        <td>{{ number_format($gasto->valor, 2) }}</td>
                        <td>{{ $gasto->user->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL REGISTRAR GASTO -->
<div class="modal fade" id="modalGasto" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('gastos.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5>Registrar Gasto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- SUCURSAL -->
                    <div class="mb-3">
                        <label>Sucursal</label>
                        <select name="sucursal_id" class="form-control" required>

                            @if($defaultSucursal)
                                <option value="{{ $defaultSucursal->id }}">
                                    {{ $defaultSucursal->sucursal }} (Principal)
                                </option>
                            @endif

                            @foreach($otrasSucursales as $s)
                                <option value="{{ $s->id }}">{{ $s->sucursal }}</option>
                            @endforeach

                        </select>
                    </div>

                    <!-- DESCRIPCIÓN -->
                    <div class="mb-3">
                        <label>Descripción</label>
                        <input type="text" name="descripcion" class="form-control" required>
                    </div>

                    <!-- MONTO -->
                    <div class="mb-3">
                        <label>Monto</label>
                        <input type="number" step="0.01" name="monto" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Guardar</button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush