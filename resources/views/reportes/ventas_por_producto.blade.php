@extends('template')

@section('title','Ventas por Producto')

@push('css')
<style>
    .table code {
        color: var(--bs-primary);
        background-color: transparent;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">

    {{-- ENCABEZADO --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h1 class="mb-1">
                <i class="fa-solid fa-chart-bar me-2"></i>
                Ventas por Producto
            </h1>
            <div class="text-muted">
                Rotación, ingresos y participación por producto
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i> Filtros
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reportes.ventas-por-producto') }}">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label for="sucursal_id" class="form-label">Sucursal</label>
                        <select name="sucursal_id" id="sucursal_id" class="form-control">
                            <option value="todas"
                                {{ $sucursalId === 'todas' ? 'selected' : '' }}>
                                Todas
                            </option>

                            @if($defaultSucursal)
                                <option value="{{ $defaultSucursal->id }}"
                                    {{ (string) $sucursalId === (string) $defaultSucursal->id ? 'selected' : '' }}>
                                    {{ $defaultSucursal->sucursal }} (Principal)
                                </option>
                            @endif

                            @foreach($otrasSucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    {{ (string) $sucursalId === (string) $sucursal->id ? 'selected' : '' }}>
                                    {{ $sucursal->sucursal }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="desde" class="form-label">Desde</label>
                        <input type="date" name="desde" id="desde"
                               class="form-control" value="{{ $desde }}">
                    </div>

                    <div class="col-md-2">
                        <label for="hasta" class="form-label">Hasta</label>
                        <input type="date" name="hasta" id="hasta"
                               class="form-control" value="{{ $hasta }}">
                    </div>

                    <div class="col-md-3">
                        <label for="ordenar_por" class="form-label">Ordenar por</label>
                        <select name="ordenar_por" id="ordenar_por" class="form-select">
                            @foreach($ordenamientos as $key => $label)
                                <option value="{{ $key }}"
                                    {{ $ordenarPor === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Consultar
                    </button>

                    <a href="{{ route('reportes.ventas-por-producto.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Exportar Excel
                    </a>

                    <a href="{{ route('reportes.ventas-por-producto') }}"
                       class="btn btn-outline-secondary">
                        <i class="fas fa-eraser me-1"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">UNIDADES VENDIDAS</div>
                    <div class="fs-4 fw-bold">
                        {{ number_format($totales['unidades']) }}
                    </div>
                    <div class="small text-muted">
                        {{ $totales['productos_count'] }} producto(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">INGRESO NETO</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totales['ingreso_neto'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Descuento: $ {{ number_format($totales['descuento_total'], 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">TOP POR UNIDADES</div>
                    @if($totales['top_unidades'])
                        <div class="fs-6 fw-bold text-truncate"
                             title="{{ $totales['top_unidades']->nombre }}">
                            {{ $totales['top_unidades']->nombre }}
                        </div>
                        <div class="small text-muted">
                            {{ number_format($totales['top_unidades']->unidades) }} unidades
                        </div>
                    @else
                        <div class="text-muted">—</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">TOP POR GANANCIA</div>
                    @if($totales['top_ganancia'])
                        <div class="fs-6 fw-bold text-truncate"
                             title="{{ $totales['top_ganancia']->nombre }}">
                            {{ $totales['top_ganancia']->nombre }}
                        </div>
                        <div class="small text-muted">
                            $ {{ number_format($totales['top_ganancia']->margen_bruto, 2) }}
                        </div>
                    @else
                        <div class="text-muted">—</div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- TABLA --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Detalle por Producto
            <span class="badge bg-secondary float-end">
                {{ $totales['productos_count'] }} registros
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th class="text-end">Unid.</th>
                            <th class="text-end">Ingreso Bruto</th>
                            <th class="text-end">Desc.</th>
                            <th class="text-end">Ingreso Neto</th>
                            <th class="text-end">Ganancia</th>
                            <th class="text-end">Margen %</th>
                            <th style="min-width:140px;">% Participación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filas as $f)
                            <tr>
                                <td><code>{{ $f->codigo }}</code></td>
                                <td>{{ $f->nombre }}</td>
                                <td class="text-end">{{ number_format($f->unidades) }}</td>
                                <td class="text-end">$ {{ number_format($f->ingreso_bruto, 2) }}</td>
                                <td class="text-end">$ {{ number_format($f->descuento_total, 2) }}</td>
                                <td class="text-end">$ {{ number_format($f->ingreso_neto, 2) }}</td>
                                <td class="text-end fw-semibold {{ $f->margen_bruto >= 0 ? 'text-success' : 'text-danger' }}">
                                    $ {{ number_format($f->margen_bruto, 2) }}
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $f->margen_porcentaje >= 20 ? 'bg-success' : ($f->margen_porcentaje >= 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $f->margen_porcentaje }}%
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px;">
                                            <div class="progress-bar bg-primary"
                                                 role="progressbar"
                                                 style="width: {{ min($f->participacion_porcentaje, 100) }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted" style="min-width:45px;">
                                            {{ $f->participacion_porcentaje }}%
                                        </small>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle me-1"></i>
                                    No se encontraron ventas para los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($totales['productos_count'] > 0)
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="2">TOTALES</td>
                                <td class="text-end">{{ number_format($totales['unidades']) }}</td>
                                <td class="text-end">$ {{ number_format($totales['ingreso_bruto'], 2) }}</td>
                                <td class="text-end">$ {{ number_format($totales['descuento_total'], 2) }}</td>
                                <td class="text-end">$ {{ number_format($totales['ingreso_neto'], 2) }}</td>
                                <td class="text-end text-success">$ {{ number_format($totales['margen_bruto'], 2) }}</td>
                                <td class="text-end">{{ $totales['margen_porcentaje'] }}%</td>
                                <td class="text-end">100%</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>
@endsection