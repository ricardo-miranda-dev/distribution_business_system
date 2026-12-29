@extends('template')

@section('title','Posicionamiento de Stock')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}"
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: "{{ session('error') }}"
});
</script>
@endif
<div class="container-fluid px-4">
    <h1 class="mt-4">Posicionamiento de Stock</h1>

    <div class="container border border-3 border-primary rounded p-4 mt-3">
        <form action="{{ route('posicionamiento.mover') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- PRODUCTO -->
                <div class="col-md-4">
                    <label>Producto</label>
                    <select name="producto_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                        @foreach($productos as $p)
                            <option value="{{ $p->id }}">{{ $p->codigo }} - {{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- LOTE -->
                <div class="col-md-4">
                    <label>Lote</label>
                    <select name="lote_id" class="form-control selectpicker" data-live-search="true" title="Seleccione"></select>
                </div>

                <!-- SUCURSAL -->
                <div class="col-md-4">
                    <label>Sucursal</label>
                    <select name="sucursal_id" class="form-control selectpicker">
                        @foreach($sucursales as $s)
                            <option value="{{ $s->id }}" {{ $s->pivot->es_default ? 'selected' : '' }}>
                                {{ $s->sucursal }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- UBICACIÓN ORIGEN -->
                <div class="col-md-4">
                    <label>Ubicación Origen</label>
                    <select name="ubicacion_origen" class="form-control selectpicker" title="Seleccione"></select>
                </div>

                <!-- STOCK -->
                <div class="col-md-2">
                    <label>Stock</label>
                    <input type="text" id="stock_actual" class="form-control" readonly>
                </div>

                <!-- CANTIDAD -->
                <div class="col-md-2">
                    <label>Cantidad a mover</label>
                    <input type="number" name="cantidad" class="form-control">
                </div>

                <!-- DESTINO -->
                <div class="col-md-4">
                    <label>Nueva Ubicación</label>
                    <input type="text" name="ubicacion_destino" class="form-control">
                </div>

                <!-- BOTÓN -->
                <div class="col-md-12">
                    <button class="btn btn-primary">
                        <i class="fa fa-arrows-alt"></i> Mover
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
$(document).ready(function(){

    // =========================
    // 1. PRODUCTO → LOTES
    // =========================
    $('select[name="producto_id"]').change(function(){

        let productoId = $(this).val();
        let $lote = $('select[name="lote_id"]');

        $lote.empty();

        if(!productoId){
            $lote.selectpicker('refresh');
            return;
        }

        fetch(`/lotes/por-producto/${productoId}`)
        .then(res => res.json())
        .then(data => {

            let lotes = Array.isArray(data) ? data : [data];

            lotes.forEach(l => {
                $lote.append(`<option value="${l.id}">${l.codigo_lote}</option>`);
            });

            $lote.selectpicker('refresh');

            // auto trigger siguiente
            $lote.trigger('change');
        });
    });

    // =========================
    // 2. LOTE → UBICACIONES
    // =========================
    $('select[name="lote_id"]').change(function(){

        let loteId = $(this).val();
        let sucursalId = $('select[name="sucursal_id"]').val();
        let $ubicacion = $('select[name="ubicacion_origen"]');

        $ubicacion.empty();

        if(!loteId) return;

        fetch(`/ubicaciones/${loteId}?sucursal_id=${sucursalId}`)
        .then(res => res.json())
        .then(data => {

            data.forEach(u => {
                $ubicacion.append(`<option value="${u.ubicacion}">
                    ${u.ubicacion} (Stock: ${u.cantidad})
                </option>`);
            });

            $ubicacion.selectpicker('refresh');

            // auto seleccionar primera
            $ubicacion.selectpicker('val', data[0]?.ubicacion);

            $ubicacion.trigger('change');
        });
    });

    // =========================
    // 3. UBICACIÓN → STOCK
    // =========================
    $('select[name="ubicacion_origen"]').change(function(){

        let loteId = $('select[name="lote_id"]').val();
        let sucursalId = $('select[name="sucursal_id"]').val();
        let ubicacion = $(this).val();

        if(!ubicacion) return;

        fetch(`/stock-ubicacion`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                lote_id: loteId,
                sucursal_id: sucursalId,
                ubicacion: ubicacion
            })
        })
        .then(res => res.json())
        .then(data => {
            $('#stock_actual').val(data.stock);
        });
    });

});
</script>
@endpush