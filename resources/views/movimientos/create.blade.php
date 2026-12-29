@extends('template')

@section('title','Registrar movimientos')

@push('css')

<style>
    #descripcion{
        resize: none;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
        <h1 class="mt-4"> Registrar movimientos</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('movimientos.index')}}">Movimientos</a></li>
            <li class="breadcrumb-item active">Registrar movimientos</li>
        </ol>
    <div class="container w-100 border border-3 border-primary rounded p-4 mt-3">
        <form action="{{ route('movimientos.store') }}" method="POST">
        @csrf
            <div class="row g-3">

                <!-- Producto -->
                <div class="col-md-4">
                    <label class="form-label">Producto:</label>
                    <select name="producto_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                        @foreach($productos as $item)
                            <option value="{{$item->id}}">{{$item->codigo.'-'.$item->nombre}}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Lote -->
                <div class="col-md-4">
                    <label class="form-label">Lote:</label>
                    <select name="lote_producto_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                    </select>
                </div>

                <!-- Tipo -->
                <div class="col-md-4">
                    <label class="form-label">Tipo Transacción:</label>
                    <select name="tipo_transaccion" class="form-control selectpicker" title="Seleccione">
                        <option value="1">Ingreso</option>
                        <option value="2">Egreso</option>
                        <option value="3">Transferencia</option>
                        <option value="4">Ajuste +</option>
                        <option value="5">Ajuste -</option>
                    </select>
                </div>

                <!-- Bodega origen -->
                <div class="col-md-3">
                    <label class="form-label">Sucursal Origen:</label>
                    <select name="bodega_origen_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                        @foreach($sucursales as $s)
                            <option value="{{$s->id}}">{{$s->sucursal}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ubicación Origen:</label>
                    <input type="text" name="ubicacion_origen" class="form-control">
                </div>

                <!-- Bodega destino -->
                <div class="col-md-3">
                    <label class="form-label">Sucursal Destino:</label>
                    <select name="bodega_destino_id" class="form-control selectpicker" data-live-search="true" title="Seleccione">
                        @foreach($sucursales as $s)
                            <option value="{{$s->id}}">{{$s->sucursal}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Ubicación Destino:</label>
                    <input type="text" name="ubicacion_destino" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Cantidad:</label>
                    <input type="number" step="" name="cantidad" class="form-control">
                </div>

                <!-- Costo -->
                <div class="col-md-3">
                    <label class="form-label">Costo:</label>
                    <input type="number" step="0.01" name="costo" class="form-control">
                </div>

                <!-- Observación -->
                <div class="col-md-6">
                    <label class="form-label">Observación:</label>
                    <input type="text" name="observacion" class="form-control">
                </div>

                <!-- BOTONES -->
                <div class="col-md-12 text-start">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-folder-plus"></i> Registrar
                    </button>

                    <a href="{{route('movimientos.create')}}" class="btn btn-secondary">
                        Limpiar
                    </a>
                </div>

            </div>
        </form>
    </div>    
        
      

                        
                        
</div>
                        
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>-->

<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){

    /*****Inicio Ubicacion referencial*******/
    let lastSuggestedDestino = null;

    const $ubicDestino = $('input[name="ubicacion_destino"]');

    $ubicDestino.on('input', function () {
        $(this).data('touched', true);
    });

    async function sugerirUbicacionDestino() {
        const productoId = $('select[name="producto_id"]').val();
        const sucDestinoId = $('select[name="bodega_destino_id"]').val();

        if (!productoId || !sucDestinoId) {
            return;
        }

        const res = await fetch(`/productos/${productoId}/ubicacion-referencial`);
        if (!res.ok) {
            return;
        }

        const data = await res.json();
        const sugerida = (data.ubicacion || '').trim();

        if (!sugerida) {
            return;
        }

        const actual = ($ubicDestino.val() || '').trim();
        const touched = $ubicDestino.data('touched') === true;

        if (!touched || actual === '' || actual === lastSuggestedDestino) {
            $ubicDestino.val(sugerida);
            lastSuggestedDestino = sugerida;
        }
    }

    $('select[name="producto_id"]').change(function(){

        $ubicDestino.data('touched', false);
        lastSuggestedDestino = null;

        let productoId = $(this).val();

        let $loteSelect = $('select[name="lote_producto_id"]');

        $loteSelect.empty(); // 🔥 LIMPIAR SIEMPRE

        if(!productoId){
            $loteSelect.selectpicker('refresh');
            return;
        }

        fetch(`/lotes/por-producto/${productoId}`)
            .then(res => res.json())
            .then(data => {

                let lotes = Array.isArray(data) ? data : [data];

                let $loteSelect = $('select[name="lote_producto_id"]');
                $loteSelect.empty();

                lotes.forEach(lote => {
                    $loteSelect.append(
                        `<option value="${lote.id}">
                            ${lote.codigo_lote}
                        </option>`
                    );
                });

                $loteSelect.selectpicker('refresh');
            });

        sugerirUbicacionDestino();
    });

    $('select[name="bodega_destino_id"]').change(function () {
        sugerirUbicacionDestino();
    });

    function toggleCampos(){
        let tipo = $('select[name="tipo_transaccion"]').val();

        // ocultar todo primero
        $('[name="bodega_origen_id"]').closest('.col-md-3').hide();
        $('[name="ubicacion_origen"]').closest('.col-md-3').hide();
        $('[name="bodega_destino_id"]').closest('.col-md-3').hide();
        $('[name="ubicacion_destino"]').closest('.col-md-3').hide();

        if(tipo == 1){ // ingreso
            $('[name="bodega_destino_id"]').closest('.col-md-3').show();
            $('[name="ubicacion_destino"]').closest('.col-md-3').show();
        }

        if(tipo == 2){ // egreso
            $('[name="bodega_origen_id"]').closest('.col-md-3').show();
            $('[name="ubicacion_origen"]').closest('.col-md-3').show();
        }

        if(tipo == 3){ // transferencia
            $('[name="bodega_origen_id"]').closest('.col-md-3').show();
            $('[name="ubicacion_origen"]').closest('.col-md-3').show();
            $('[name="bodega_destino_id"]').closest('.col-md-3').show();
            $('[name="ubicacion_destino"]').closest('.col-md-3').show();
        }

        if(tipo == 4 || tipo == 5){ // ajustes
            $('[name="bodega_destino_id"]').closest('.col-md-3').show();
            $('[name="ubicacion_destino"]').closest('.col-md-3').show();
        }
    }

    toggleCampos();

    $('select[name="tipo_transaccion"]').change(function(){
        toggleCampos();
        sugerirUbicacionDestino();
    });

    /******Fin ubicacion referencial*******/

});
</script>

@endpush


