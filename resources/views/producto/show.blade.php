@extends('template')

@section('title','Ver producto')



@section('content')

@if(session('success'))
<script>
    let message = "{{ session('success') }}";

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
    });

    Toast.fire({
        icon: "success",
        title: message
    });
</script>
@endif

<div class="container-fluid px-4">

    <h1 class="mt-4">Ver Producto</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('panel') }}">
                Inicio
            </a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('productos.index') }}">
                Productos
            </a>
        </li>

        <li class="breadcrumb-item active">
            Ver producto
        </li>
    </ol>

    <div class="container w-100 border border-3 border-secondary rounded p-4 mt-3">

        {{-- CODIGO --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-barcode"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Código:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->codigo }}"
                >

            </div>

        </div>

        {{-- NOMBRE --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-box"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Nombre:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->nombre }}"
                >

            </div>

        </div>

        {{-- DESCRIPCION --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-align-left"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Descripción:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <textarea
                    disabled
                    class="form-control"
                    rows="3"
                >{{ $producto->descripcion }}</textarea>

            </div>

        </div>

        {{-- MARCA --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-tag"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Marca:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->marca->caracteristica->nombre }}"
                >

            </div>

        </div>

        {{-- PRESENTACION --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-box-open"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Presentación:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->presentacione->caracteristica->nombre }}"
                >

            </div>

        </div>

        {{-- FECHA --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-calendar-days"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Fecha vencimiento:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->fecha_vencimiento ?: 'No tiene' }}"
                >

            </div>

        </div>

        {{-- STOCK --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-cubes"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Stock:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->stock }}"
                >

            </div>

        </div>

        {{-- REG SAN --}}
        <div class="row mb-3">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-file-shield"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Registro sanitario:"
                    >

                </div>

            </div>

            <div class="col-sm-8">

                <input
                    disabled
                    type="text"
                    class="form-control"
                    value="{{ $producto->regsan }}"
                >

            </div>

        </div>

        {{-- CATEGORIAS --}}
        <div class="row mb-4">

            <div class="col-sm-4">

                <div class="input-group mb-3">

                    <span class="input-group-text">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>

                    <input
                        disabled
                        type="text"
                        class="form-control"
                        value="Categorías:"
                    >

                </div>

            </div>

            <div class="col-sm-8 d-flex flex-wrap gap-2">

                @foreach($producto->categorias as $categoria)

                    <span class="rounded-pill px-3 py-2 bg-secondary text-white">
                        {{ $categoria->caracteristica->nombre }}
                    </span>

                @endforeach

            </div>

        </div>

        {{-- IMAGEN --}}
        <div class="row">

            <div class="col-12">

                <div class="card border-0">

                    <div class="card-header bg-dark text-white">
                        Imagen del producto
                    </div>

                    <div class="card-body text-center">

                        @if($producto->img_path)

                            <img
                                src="{{ asset('storage/productos/'.$producto->img_path) }}"
                                alt="{{ $producto->nombre }}"
                                class="img-fluid rounded border border-4"
                                style="max-height:700px; width:100%; object-fit:contain;"
                            >

                        @else

                            <div class="alert alert-secondary mb-0">
                                El producto no tiene imagen
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection