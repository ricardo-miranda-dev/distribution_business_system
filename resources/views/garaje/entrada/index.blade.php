@extends('template')
@section('title','Entrada de Vehículo')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    Swal.fire({icon:'success', title:@json(session('success')), timer:2000, showConfirmButton:false});
});
</script>
@endif
@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    Swal.fire({icon:'error', title:'Error', text:@json(session('error'))});
});
</script>
@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Entrada de Vehículo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Entrada de Vehículo</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-car me-1"></i> Registrar ingreso</div>
        <div class="card-body">
            <form action="{{ route('garaje.entrada.store') }}" method="POST" id="formEntrada">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Placa:</label>
                        <input type="text" name="placa" class="form-control text-uppercase" required autofocus
                               value="{{ old('placa') }}" placeholder="ABC-1234">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tipo de vehículo:</label>
                        <select name="tipo_vehiculo_id" class="form-select" required>
                            <option value="">Seleccione...</option>
                            @foreach($tipos as $t)
                                <option value="{{ $t->id }}" {{ old('tipo_vehiculo_id')==$t->id?'selected':'' }}>{{ $t->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Cubículo (opcional, se asigna automático):</label>
                        <select name="cubiculo_id" class="form-select">
                            <option value="">Automático</option>
                            @foreach($cubiculosLibres as $c)
                                <option value="{{ $c->id }}">{{ $c->codigo }} — {{ $c->tipoVehiculo?->nombre ?? 'Cualquiera' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-ticket me-1"></i> Generar Ticket</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@if(session('ticket_print_id'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    window.open("{{ route('garaje.tickets.print', session('ticket_print_id')) }}", "_blank", "width=400,height=600");
});
</script>
@endif
@endsection