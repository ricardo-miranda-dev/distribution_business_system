@extends('template')

@section('title', 'Producto registrado')

@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Producto registrado</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('panel') }}">Inicio</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('productos.index') }}">Productos</a>
        </li>
        <li class="breadcrumb-item active">Registro exitoso</li>
    </ol>

    <div class="card border border-secondary shadow-sm" style="max-width: 640px;">
        <div class="card-body p-4">
            <p class="text-muted mb-4">El producto quedó guardado. Puedes ver la ficha completa, volver al listado o registrar otro.</p>

            <dl class="row mb-0">
                <dt class="col-sm-3">Código</dt>
                <dd class="col-sm-9">{{ $producto->codigo }}</dd>
                <dt class="col-sm-3">Nombre</dt>
                <dd class="col-sm-9">{{ $producto->nombre }}</dd>
            </dl>

            <div class="mt-4 d-flex flex-wrap gap-2">
                @if($producto->img_path)
                    <button type="button" class="btn btn-outline-primary" id="btnVerImagenProducto">
                        <i class="fa-regular fa-image me-1"></i> Visualizar imagen
                    </button>
                @else
                    <span class="text-muted small align-self-center">Sin imagen adjunta</span>
                @endif
            </div>

            <hr class="my-4">

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('productos.show', $producto) }}" class="btn btn-secondary">
                    Ver ficha completa
                </a>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                    Ir al listado
                </a>
                <a href="{{ route('productos.create') }}" class="btn btn-primary">
                    Registrar otro
                </a>
            </div>
        </div>
    </div>
</div>

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if(session('success'))
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
    });
    Toast.fire({
        icon: 'success',
        title: @json(session('success')),
    });
    @endif

    @if($producto->img_path)
    const urlImagen = @json(asset('storage/productos/'.$producto->img_path));
    const nombreProducto = @json($producto->nombre);
    document.getElementById('btnVerImagenProducto').addEventListener('click', function () {
        Swal.fire({
            title: nombreProducto,
            width: 'min(92vw, 900px)',
            padding: '1rem',
            html: '<div class="text-center">' +
                '<img src=' + JSON.stringify(urlImagen) + ' alt="" loading="lazy" ' +
                'class="img-fluid rounded border border-4" ' +
                'style="max-height:70vh;width:100%;object-fit:contain;">' +
                '</div>',
            showCloseButton: true,
            confirmButtonText: 'Cerrar',
            focusConfirm: false,
        });
    });
    @endif
});
</script>
@endpush
@endsection
