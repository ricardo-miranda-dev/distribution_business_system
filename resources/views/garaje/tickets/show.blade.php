@extends('template')
@section('title','Ver Ticket')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Ver Ticket</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('garaje.tickets.index') }}">Tickets</a></li>
        <li class="breadcrumb-item active">{{ $ticket->codigo_barras }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <i class="fa-solid fa-ticket me-1"></i> {{ $ticket->codigo_barras }}
            @if($ticket->estado==='abierto') <span class="badge bg-warning text-dark">Abierto</span>
            @elseif($ticket->estado==='cerrado') <span class="badge bg-success">Cerrado</span>
            @else <span class="badge bg-danger">Anulado</span> @endif
        </div>
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-car"></i></span><input disabled class="form-control" value="Placa:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->placa }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-truck"></i></span><input disabled class="form-control" value="Tipo:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->tipoVehiculo?->nombre }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-square-parking"></i></span><input disabled class="form-control" value="Cubículo:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->cubiculo?->codigo ?? '—' }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-calendar"></i></span><input disabled class="form-control" value="Ingreso:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->fecha_hora_ingreso->format('d-m-Y H:i') }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-calendar"></i></span><input disabled class="form-control" value="Salida:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->fecha_hora_salida?->format('d-m-Y H:i') ?? '—' }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-clock"></i></span><input disabled class="form-control" value="Horas cobradas:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->horas_cobradas ?? '—' }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-money-bill"></i></span><input disabled class="form-control" value="Total:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->total !== null ? '$'.number_format($ticket->total,2) : '—' }}"></div>
            </div>
            <div class="row mb-2">
                <div class="col-sm-4"><div class="input-group"><span class="input-group-text"><i class="fa-solid fa-credit-card"></i></span><input disabled class="form-control" value="Método pago:"></div></div>
                <div class="col-sm-8"><input disabled class="form-control" value="{{ $ticket->metodo_pago_legible }}"></div>
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('garaje.tickets.print', $ticket) }}" target="_blank" class="btn btn-danger"><i class="fa-solid fa-print me-1"></i> Reimprimir ticket</a>
            @if($ticket->estado === 'abierto')
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#anularModal"><i class="fa-solid fa-ban me-1"></i> Anular ticket</button>
            @endif
        </div>
    </div>
</div>

@if($ticket->estado === 'abierto')
<div class="modal fade" id="anularModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('garaje.tickets.anular', $ticket) }}" method="POST">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Anular Ticket</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label class="form-label">Motivo de anulación:</label>
                    <textarea name="motivo" class="form-control" rows="3" required minlength="5"></textarea>
                    <small class="text-muted">Solo jefe/supervisor/admin puede anular.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-danger">Confirmar anulación</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection