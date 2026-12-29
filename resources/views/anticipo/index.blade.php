@extends('template')

@section('title','Anticipos')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" />
@endpush

@section('content')

@if(session('success'))
<script>
Swal.fire({ icon: 'success', title: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
</script>
@endif

@if(session('error'))
<script>
Swal.fire({ icon: 'error', title: "{{ session('error') }}" });
</script>
@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Anticipos</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Anticipos</li>
    </ol>

    <div class="mb-4">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            Nuevo Registro
        </button>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla Anticipos
        </div>

        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Descripción</th>
                        <th>Monto</th>
                        <th>Observación</th>
                        <th>Estado</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($anticipos as $a)
                    <tr>
                        <td>{{ $a->id }}</td>
                        <td>{{ $a->sucursal->sucursal ?? '-' }}</td>
                        <td>{{ $a->descripcion }}</td>
                        <td>{{ number_format($a->monto, 2) }}</td>
                        <td>{{ $a->observacion }}</td>
                        <td>
                            @if($a->estado == 1)
                                <span class="badge bg-primary">Activo</span>
                            @else
                                <span class="badge bg-danger">Anulado</span>
                            @endif
                        </td>
                        <td>{{ $a->user->name ?? '-' }}</td>
                        <td>{{ $a->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('anticipos.store') }}">
            @csrf

            <input type="hidden" name="sucursal_id" value="{{ $defaultSucursal->id ?? '' }}">

            <div class="modal-content">
                
                <div class="modal-header">
                    <h5>Nuevo Anticipo</h5>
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
                    <div class="mb-3">
                        <label>Monto</label>
                        <input type="number" step="0.01" name="monto" class="form-control" required>
                        @error('monto')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Descripción</label>
                        <input type="text" name="descripcion" class="form-control" required>
                        @error('descripcion')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>Observación</label>
                        <input type="text" name="observacion" class="form-control">
                        @error('observacion')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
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