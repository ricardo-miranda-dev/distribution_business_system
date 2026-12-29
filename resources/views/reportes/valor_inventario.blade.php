@extends('template')

@section('title','Valor del Inventario')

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
                <i class="fa-solid fa-warehouse me-2"></i>
                Valor del Inventario
            </h1>
            <div class="text-muted">
                Existencias actuales valoradas a costo
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i> Filtros
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reportes.valor-inventario') }}">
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

                    <div class="col-md-4">
                        <label for="buscar" class="form-label">Buscar producto</label>
                        <input type="text" name="buscar" id="buscar"
                               class="form-control"
                               value="{{ $buscar }}"
                               placeholder="Código o nombre...">
                    </div>

                    <div class="col-md-3">
                        <label for="solo_con_stock" class="form-label">Opciones</label>
                        <div class="form-check mt-2">
                            <input type="checkbox"
                                   name="solo_con_stock"
                                   id="solo_con_stock"
                                   value="1"
                                   class="form-check-input"
                                   {{ $soloConStock ? 'checked' : '' }}>
                            <label class="form-check-label" for="solo_con_stock">
                                Solo con stock
                            </label>
                        </div>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Consultar
                    </button>

                    <a href="{{ route('reportes.valor-inventario.excel', request()->query()) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Exportar Excel
                    </a>

                    <a href="{{ route('reportes.valor-inventario') }}"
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
                    <div class="text-muted small">VALOR TOTAL INVENTARIO</div>
                    <div class="fs-4 fw-bold text-primary">
                        $ {{ number_format($totales['valor_total'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        A costo, {{ $totales['productos_count'] }} producto(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">UNIDADES EN STOCK</div>
                    <div class="fs-4 fw-bold">
                        {{ number_format($totales['unidades']) }}
                    </div>
                    <div class="small text-muted">
                        {{ $totales['lotes_count'] }} lote(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">
                        PRÓX. VENCER (≤{{ $diasProximoVencer }}d)
                    </div>
                    <div class="fs-4 fw-bold text-warning">
                        $ {{ number_format($totales['valor_proximo_vencer'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        {{ number_format($totales['unidades_proximas_vencer']) }} unidades
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">VENCIDO</div>
                    <div class="fs-4 fw-bold text-danger">
                        $ {{ number_format($totales['valor_vencido'], 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        {{ number_format($totales['unidades_vencidas']) }} unidades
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
                            <th class="text-center">Lotes</th>
                            <th class="text-end">Unidades</th>
                            <th class="text-end">Costo Unit.</th>
                            <th class="text-end">Valor Total</th>
                            <th class="text-center">Próx. Venc.</th>
                            <th class="text-center">Vencidos</th>
                            <th class="text-center">Próx. Vencimiento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filas as $f)
                            <tr class="{{ $f->tiene_vencidos ? 'table-danger' : ($f->tiene_alerta_vencimiento ? 'table-warning' : '') }}">
                                <td><code>{{ $f->codigo }}</code></td>
                                <td>{{ $f->nombre }}</td>
                                <td class="text-center">{{ $f->lotes_count }}</td>
                                <td class="text-end">{{ number_format($f->unidades) }}</td>
                                <td class="text-end">$ {{ number_format($f->costo_unitario, 2) }}</td>
                                <td class="text-end fw-semibold">$ {{ number_format($f->valor_total, 2) }}</td>
                                <td class="text-center">
                                    @if($f->unidades_proximas_vencer > 0)
                                        <span class="badge bg-warning text-dark"
                                              title="$ {{ number_format($f->valor_proximo_vencer, 2) }}">
                                            ⚠ {{ $f->unidades_proximas_vencer }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($f->unidades_vencidas > 0)
                                        <span class="badge bg-danger"
                                              title="$ {{ number_format($f->valor_vencido, 2) }}">
                                            ✕ {{ $f->unidades_vencidas }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $f->fecha_proximo_vencer
                                        ? \Carbon\Carbon::parse($f->fecha_proximo_vencer)->format('d/m/Y')
                                        : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle me-1"></i>
                                    No se encontraron productos con los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($totales['productos_count'] > 0)
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="2">TOTALES</td>
                                <td class="text-center">{{ $totales['lotes_count'] }}</td>
                                <td class="text-end">{{ number_format($totales['unidades']) }}</td>
                                <td></td>
                                <td class="text-end text-primary">
                                    $ {{ number_format($totales['valor_total'], 2) }}
                                </td>
                                <td class="text-center text-warning">
                                    {{ $totales['unidades_proximas_vencer'] > 0
                                        ? number_format($totales['unidades_proximas_vencer'])
                                        : '—' }}
                                </td>
                                <td class="text-center text-danger">
                                    {{ $totales['unidades_vencidas'] > 0
                                        ? number_format($totales['unidades_vencidas'])
                                        : '—' }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

</div>
@endsection