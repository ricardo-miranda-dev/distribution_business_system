@extends('template')

@section('title','Rentabilidad por Producto')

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
                <i class="fa-solid fa-chart-line me-2"></i>
                Rentabilidad por Producto
            </h1>
            <div class="text-muted">
                Margen bruto por producto en el período seleccionado
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i> Filtros
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reportes.rentabilidad-productos') }}">
                <div class="row g-3">

                    <div class="col-md-4">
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

                    <div class="col-md-3">
                        <label for="desde" class="form-label">Desde</label>
                        <input type="date" name="desde" id="desde"
                               class="form-control" value="{{ $desde }}">
                    </div>

                    <div class="col-md-3">
                        <label for="hasta" class="form-label">Hasta</label>
                        <input type="date" name="hasta" id="hasta"
                               class="form-control" value="{{ $hasta }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Consultar
                    </button>

                    <a href="{{ route('reportes.rentabilidad-productos.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Exportar Excel
                    </a>

                    <a href="{{ route('reportes.rentabilidad-productos') }}"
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
                    <div class="text-muted small">INGRESO NETO</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totales['ingreso_neto'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        {{ $totales['productos_count'] }} producto(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">COSTO TOTAL</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totales['costo_total'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Costo de lotes vendidos
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">MARGEN BRUTO</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totales['margen_bruto'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Ingreso - Costo
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">MARGEN %</div>
                    <div class="fs-4 fw-bold">
                        {{ $totales['margen_porcentaje'] }}%
                    </div>
                    <div class="small text-muted">
                        Sobre ingreso neto
                    </div>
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
                            <th class="text-end">P. Prom.</th>
                            <th class="text-end">C. Prom.</th>
                            <th class="text-end">Ingreso Neto</th>
                            <th class="text-end">Costo</th>
                            <th class="text-end">Margen $</th>
                            <th class="text-end">Margen %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filas as $f)
                            <tr>
                                <td><code>{{ $f->codigo }}</code></td>
                                <td>{{ $f->nombre }}</td>
                                <td class="text-end">{{ number_format($f->unidades) }}</td>
                                <td class="text-end">$ {{ number_format($f->precio_promedio_unitario, 2) }}</td>
                                <td class="text-end">$ {{ number_format($f->costo_promedio_unitario, 2) }}</td>
                                <td class="text-end">$ {{ number_format($f->ingreso_neto, 2) }}</td>
                                <td class="text-end">$ {{ number_format($f->costo_total, 2) }}</td>
                                <td class="text-end fw-semibold {{ $f->margen_bruto >= 0 ? 'text-success' : 'text-danger' }}">
                                    $ {{ number_format($f->margen_bruto, 2) }}
                                </td>
                                <td class="text-end">
                                    <span class="badge {{ $f->margen_porcentaje >= 20 ? 'bg-success' : ($f->margen_porcentaje >= 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ $f->margen_porcentaje }}%
                                    </span>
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
                                <td colspan="3" class="text-end">
                                    $ {{ number_format($totales['ingreso_neto'], 2) }}
                                </td>
                                <td class="text-end">
                                    $ {{ number_format($totales['costo_total'], 2) }}
                                </td>
                                <td class="text-end text-success">
                                    $ {{ number_format($totales['margen_bruto'], 2) }}
                                </td>
                                <td class="text-end">{{ $totales['margen_porcentaje'] }}%</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>
@endsection