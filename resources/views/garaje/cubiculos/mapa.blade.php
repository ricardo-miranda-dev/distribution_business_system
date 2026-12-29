@extends('template')
@section('title','Mapa de Cubículos')

@push('css')
<style>
    .mapa-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 10px;
    }
    .cubiculo {
        aspect-ratio: 1 / 1;
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        position: relative;
        cursor: pointer;
        transition: transform .15s, box-shadow .15s;
        border: 2px solid rgba(0,0,0,.1);
        box-shadow: 0 2px 6px rgba(0,0,0,.08);
    }
    .cubiculo:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(0,0,0,.18);
    }
    .cubiculo .codigo { font-size: 1rem; line-height: 1; }
    .cubiculo .tipo   { font-size: 0.65rem; opacity: .8; margin-top: 3px; }
    .cubiculo.libre         { background: #d4edda; color: #155724; border-color: #28a745; }
    .cubiculo.ocupado       { background: #f8d7da; color: #721c24; border-color: #dc3545; }
    .cubiculo.mantenimiento { background: #fff3cd; color: #856404; border-color: #ffc107; }

    .metric-card {
        border-radius: 12px;
        padding: 16px;
        color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,.12);
    }
    .metric-card h2 { margin: 0; font-size: 2rem; font-weight: 700; }
    .metric-card small { font-size: .8rem; opacity: .9; }
    .metric-total  { background: linear-gradient(135deg, #4e73df, #224abe); }
    .metric-libre  { background: linear-gradient(135deg, #1cc88a, #13855c); }
    .metric-ocup   { background: linear-gradient(135deg, #e74a3b, #be2617); }
    .metric-pct    { background: linear-gradient(135deg, #f6c23e, #dda20a); }

    .leyenda span { display: inline-flex; align-items: center; margin-right: 16px; font-size: .9rem; }
    .leyenda .dot { width: 14px; height: 14px; border-radius: 50%; display: inline-block; margin-right: 6px; }
</style>
@endpush

@section('content')
@php
    $total = $cubiculos->count();
    $libres = $cubiculos->where('estado','libre')->count();
    $ocupados = $cubiculos->where('estado','ocupado')->count();
    $mant = $cubiculos->where('estado','mantenimiento')->count();
    $pct = $total > 0 ? round(($ocupados / $total) * 100, 1) : 0;
@endphp

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h1 class="mb-0">Mapa de Cubículos</h1>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
                <li class="breadcrumb-item"><a href="{{route('garaje.cubiculos.index')}}">Cubículos</a></li>
                <li class="breadcrumb-item active">Mapa</li>
            </ol>
        </div>
        <a href="{{ route('garaje.cubiculos.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-list me-1"></i> Ver listado
        </a>
    </div>

    {{-- MÉTRICAS --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="metric-card metric-total">
                <small>TOTAL CUBÍCULOS</small>
                <h2>{{ $total }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card metric-libre">
                <small>LIBRES</small>
                <h2>{{ $libres }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card metric-ocup">
                <small>OCUPADOS</small>
                <h2>{{ $ocupados }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card metric-pct">
                <small>OCUPACIÓN</small>
                <h2>{{ $pct }}%</h2>
            </div>
        </div>
    </div>

    {{-- LEYENDA + REFRESCO --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="leyenda">
            <span><i class="dot" style="background:#28a745"></i>Libre</span>
            <span><i class="dot" style="background:#dc3545"></i>Ocupado</span>
            <span><i class="dot" style="background:#ffc107"></i>Mantenimiento</span>
        </div>
        <div>
            <button class="btn btn-sm btn-outline-primary" onclick="location.reload()">
                <i class="fa-solid fa-rotate me-1"></i> Refrescar
            </button>
            <small class="text-muted ms-2" id="reloj"></small>
        </div>
    </div>

    {{-- GRID DE CUBÍCULOS --}}
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <i class="fa-solid fa-square-parking me-1"></i> Vista del parqueadero
        </div>
        <div class="card-body">
            <div class="mapa-container">
                @forelse($cubiculos as $c)
                    <div class="cubiculo {{ $c->estado }}"
                         data-bs-toggle="tooltip"
                         data-bs-placement="top"
                         title="{{ $c->codigo }} · {{ $c->tipoVehiculo?->nombre ?? 'Cualquiera' }} · {{ ucfirst($c->estado) }}{{ $c->zona ? ' · '.$c->zona : '' }}">
                        <div class="codigo">{{ $c->codigo }}</div>
                        <div class="tipo">{{ $c->tipoVehiculo?->nombre ?? '—' }}</div>
                        @if($c->estado === 'ocupado' && $c->ticketAbierto)
                            <div class="tipo" style="font-size:.6rem">{{ $c->ticketAbierto->placa }}</div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-warning mb-0 w-100">
                        No hay cubículos registrados. <a href="{{ route('garaje.cubiculos.index') }}">Crear cubículos</a>.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('js')
<script>
    // Inicializar tooltips de Bootstrap
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    });

    // Reloj en vivo
    function actualizarReloj() {
        const now = new Date();
        const hh = String(now.getHours()).padStart(2,'0');
        const mm = String(now.getMinutes()).padStart(2,'0');
        const ss = String(now.getSeconds()).padStart(2,'0');
        document.getElementById('reloj').textContent = hh+':'+mm+':'+ss;
    }
    setInterval(actualizarReloj, 1000);
    actualizarReloj();
</script>
@endpush
@endsection