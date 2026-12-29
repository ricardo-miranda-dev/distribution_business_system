@extends('template')
@section('title','Salida y Cobro')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function(){
    Swal.fire({icon:'success', title:@json(session('success')), timer:2500, showConfirmButton:false});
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
    <h1 class="mt-4">Salida y Cobro</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Salida y Cobro</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-barcode me-1"></i> Escanear ticket o placa</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-8">
                    <input type="text" id="inputCodigo" class="form-control form-control-lg" placeholder="Escanee código o escriba placa" autofocus>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-primary btn-lg w-100" onclick="buscarTicket()">Buscar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card d-none" id="cardResultado">
        <div class="card-header bg-primary text-white"><i class="fas fa-cash-register me-1"></i> Datos del cobro</div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6"><strong>Ticket:</strong> <span id="rCodigo"></span></div>
                <div class="col-md-6"><strong>Placa:</strong> <span id="rPlaca"></span></div>
                <div class="col-md-6"><strong>Tipo:</strong> <span id="rTipo"></span></div>
                <div class="col-md-6"><strong>Cubículo:</strong> <span id="rCubiculo"></span></div>
                <div class="col-md-6"><strong>Ingreso:</strong> <span id="rIngreso"></span></div>
                <div class="col-md-6"><strong>Tarifa/hora:</strong> $<span id="rTarifa"></span></div>
            </div>
            <hr>
            <div class="row text-center mb-3">
                <div class="col-md-3"><div class="border rounded p-2"><small>Tiempo</small><h4 id="rMinutos"></h4></div></div>
                <div class="col-md-3"><div class="border rounded p-2"><small>Horas cobradas</small><h4 id="rHoras"></h4></div></div>
                <div class="col-md-3"><div class="border rounded p-2"><small>Subtotal</small><h4>$<span id="rSubtotal"></span></h4></div></div>
                <div class="col-md-3"><div class="border rounded p-2 bg-success text-white"><small>TOTAL</small><h3>$<span id="rTotal"></span></h3></div></div>
            </div>
            <form id="formCerrar" method="POST">
                @csrf
                <label class="form-label fw-bold">Método de pago:</label>
                <div class="row g-2 mb-3">
                    <div class="col-md-3"><button type="button" class="btn btn-outline-primary w-100 metodo-btn" data-metodo="efectivo">Efectivo</button></div>
                    <div class="col-md-3"><button type="button" class="btn btn-outline-primary w-100 metodo-btn" data-metodo="transferencia">Transferencia</button></div>
                    <div class="col-md-3"><button type="button" class="btn btn-outline-primary w-100 metodo-btn" data-metodo="tarjeta_credito">Tarjeta Crédito</button></div>
                    <div class="col-md-3"><button type="button" class="btn btn-outline-primary w-100 metodo-btn" data-metodo="tarjeta_debito">Tarjeta Débito</button></div>
                </div>
                <input type="hidden" name="metodo_pago" id="inputMetodo">
                <button type="submit" class="btn btn-success btn-lg w-100" disabled id="btnCobrar"><i class="fa-solid fa-check me-1"></i> Cobrar y cerrar ticket</button>
            </form>
        </div>
    </div>
</div>

<script>
let ticketActual = null;

document.getElementById('inputCodigo').addEventListener('keypress', function(e){
    if(e.key === 'Enter'){ e.preventDefault(); buscarTicket(); }
});

function buscarTicket(){
    const codigo = document.getElementById('inputCodigo').value.trim();
    if(!codigo) return;
    fetch("{{ route('garaje.salida.buscar') }}", {
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
        body: JSON.stringify({codigo})
    })
    .then(r => r.json())
    .then(d => {
        if(!d.ok){ Swal.fire({icon:'error',title:'No encontrado',text:d.msg}); return; }
        ticketActual = d.ticket;
        document.getElementById('rCodigo').textContent = d.ticket.codigo;
        document.getElementById('rPlaca').textContent = d.ticket.placa;
        document.getElementById('rTipo').textContent = d.ticket.tipo;
        document.getElementById('rCubiculo').textContent = d.ticket.cubiculo || '—';
        document.getElementById('rIngreso').textContent = d.ticket.ingreso;
        document.getElementById('rTarifa').textContent = d.ticket.tarifa_hora.toFixed(2);
        document.getElementById('rMinutos').textContent = d.calculo.minutos + ' min';
        document.getElementById('rHoras').textContent = d.calculo.horas_cobradas;
        document.getElementById('rSubtotal').textContent = d.calculo.subtotal.toFixed(2);
        document.getElementById('rTotal').textContent = d.calculo.total.toFixed(2);
        document.getElementById('formCerrar').action = '/garaje/salida/' + d.ticket.id + '/cerrar';
        document.getElementById('cardResultado').classList.remove('d-none');
        document.getElementById('inputMetodo').value = '';
        document.getElementById('btnCobrar').disabled = true;
        document.querySelectorAll('.metodo-btn').forEach(b => b.classList.remove('active','btn-primary'));
    })
    .catch(() => Swal.fire({icon:'error',title:'Error de conexión'}));
}

document.querySelectorAll('.metodo-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        document.querySelectorAll('.metodo-btn').forEach(b => b.classList.remove('active','btn-primary'));
        this.classList.add('active','btn-primary');
        document.getElementById('inputMetodo').value = this.dataset.metodo;
        document.getElementById('btnCobrar').disabled = false;
    });
});
</script>
@endsection