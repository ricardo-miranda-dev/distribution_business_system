@extends('template')

@section('title','Actualizar Precios')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: "{{ session('error') }}"
    });
</script>
@endif

<div class="container-fluid px-4">

    <h1 class="mt-4">Actualizar Precio</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('precioproductos.index') }}">Lista de Precios</a></li>
        <li class="breadcrumb-item active">Actualizar</li>
    </ol>

    <div class="card">
        <div class="card-header">
            <strong>Producto:</strong> {{ $producto->nombre }} <br>
            <small class="text-muted">Código: {{ $producto->codigo }}</small>
        </div>

        <div class="card-body">

            <form action="{{ route('precioproductos.store') }}" method="POST">
                @csrf

                <input type="hidden" name="producto_id" value="{{ $producto->id }}">

                <div class="row g-3">

                    <!-- PVP -->
                    <div class="col-md-4">
                        <label class="form-label">Precio PVP</label>
                        <input type="number" step="0.01" name="pvp"
                               class="form-control"
                               value="{{ $precioActual->pvp ?? 0 }}">
                    </div>

                    <!-- P2 -->
                    <div class="col-md-4">
                        <label class="form-label">Precio P2</label>
                        <input type="number" step="0.01" name="p2"
                               class="form-control"
                               value="{{ $precioActual->p2 ?? 0 }}">
                    </div>

                    <!-- P3 -->
                    <div class="col-md-4">
                        <label class="form-label">Precio P3</label>
                        <input type="number" step="0.01" name="p3"
                               class="form-control"
                               value="{{ $precioActual->p3 ?? 0 }}">
                    </div>

                </div>

                <hr>

                <div class="text-end">
                    <a href="{{ route('precioproductos.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Guardar
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection