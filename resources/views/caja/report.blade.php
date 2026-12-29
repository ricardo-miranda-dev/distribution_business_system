@extends('template')

@section('title', 'Reporte de Caja')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
@if(session('success'))
<script>
    Swal.fire({ icon: 'success', title: '{{ session('success') }}', timer: 2500, showConfirmButton: false });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({ icon: 'error', title: 'Error', text: '{{ session('error') }}' });
</script>
@endif

<div class="container-fluid px-4">

    {{-- ENCABEZADO --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <div>
            <h1 class="mb-1">
                <i class="fa-solid fa-cash-register me-2"></i>
                Reporte de Caja
            </h1>
            <div class="text-muted">
                Cierres de caja por sucursal y período
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-filter me-1"></i> Filtros
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('cajas.report') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="sucursal_id" class="form-label">Sucursal</label>
                        <select name="sucursal_id" id="sucursal_id" class="form-control">
                            <option value="">Todas</option>
                            @if($defaultSucursal)
                                <option value="{{ $defaultSucursal->id }}"
                                    {{ request('sucursal_id') == $defaultSucursal->id ? 'selected' : '' }}>
                                    {{ $defaultSucursal->sucursal }} (Principal)
                                </option>
                            @endif
                            @foreach($otrasSucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    {{ request('sucursal_id') == $sucursal->id ? 'selected' : '' }}>
                                    {{ $sucursal->sucursal }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select name="estado" id="estado" class="form-select">
                            <option value="">Todas</option>
                            <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Abiertas</option>
                            <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Cerradas</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="desde" class="form-label">Desde</label>
                        <input type="date" name="desde" id="desde" class="form-control"
                               value="{{ request('desde') }}">
                    </div>

                    <div class="col-md-2">
                        <label for="hasta" class="form-label">Hasta</label>
                        <input type="date" name="hasta" id="hasta" class="form-control"
                               value="{{ request('hasta') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Consultar
                    </button>

                    <!-- 
                    
                    <a href="#"
                       class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Exportar Excel
                    </a> -->

                    <a href="{{ route('cajas.report') }}"
                       class="btn btn-outline-secondary">
                        <i class="fas fa-eraser me-1"></i> Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- KPIs --}}
    @php
        $totalIngresos       = $reportes->where('estado', 0)->sum('total_ingresos');
        $totalEgresos        = $reportes->where('estado', 0)->sum('total_egresos');
        $totalFisico         = $reportes->where('estado', 0)->sum('total_fisico');
        $totalDiferencia     = $reportes->where('estado', 0)->sum('diferencia');
        $cantidadCerradas    = $reportes->where('estado', 0)->count();
        $cantidadAbiertas    = $reportes->where('estado', 1)->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-primary border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">TOTAL INGRESOS</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalIngresos, 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        {{ $cantidadCerradas }} cierre(s) procesado(s)
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-danger border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">TOTAL EGRESOS</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalEgresos, 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Gastos del período
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">TOTAL FÍSICO (EFECTIVO)</div>
                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalFisico, 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Efectivo - egresos
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-start {{ $totalDiferencia < 0 ? 'border-danger' : 'border-info' }} border-4 h-100">
                <div class="card-body">
                    <div class="text-muted small">DIFERENCIA ACUMULADA</div>
                    <div class="fs-4 fw-bold {{ $totalDiferencia < 0 ? 'text-danger' : '' }}">
                        $ {{ number_format($totalDiferencia, 2, '.', ',') }}
                    </div>
                    <div class="small text-muted">
                        Contado vs. esperado
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLA --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Resumen de Cierres de Caja
            <span class="badge bg-secondary float-end">
                {{ $reportes->count() }} registro(s)
            </span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaCaja" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Sucursal</th>
                            <th>Apertura</th>
                            <th>Responsable Apertura</th>
                            <th>Cierre</th>
                            <th>Responsable Cierre</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end">Apertura</th>
                            <th class="text-end">Efectivo</th>
                            <th class="text-end">Tarjeta</th>
                            <th class="text-end">Transferencia</th>
                            <th class="text-end">Egresos</th>
                            <th class="text-end">Total Físico</th>
                            <th class="text-end">Total Ingresos</th>
                            <th class="text-end">Diferencia</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reportes as $r)
                            <tr>
                                <td><code>{{ $r->codigo_caja }}</code></td>
                                <td>{{ $r->nombre_sucursal }}</td>
                                <td>{{ \Carbon\Carbon::parse($r->fecha_apertura)->format('d/m/Y H:i') }}</td>
                                <td>{{ $r->usuario_apertura }}</td>
                                <td>
                                    {{ $r->fecha_cierre
                                        ? \Carbon\Carbon::parse($r->fecha_cierre)->format('d/m/Y H:i')
                                        : '—' }}
                                </td>
                                <td>{{ $r->usuario_cierre ?? '—' }}</td>
                                <td class="text-center">
                                    @if($r->estado == 1)
                                        <span class="badge bg-primary">Abierta</span>
                                    @else
                                        <span class="badge bg-secondary">Cerrada</span>
                                    @endif
                                </td>
                                <td class="text-end">$ {{ number_format($r->monto_sistema, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_efectivo, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_tarjeta, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_transferencia, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_egresos, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_fisico, 2) }}</td>
                                <td class="text-end">$ {{ number_format($r->total_ingresos, 2) }}</td>
                                <td class="text-end">
                                    @if($r->estado == 0)
                                        <span class="fw-bold {{ $r->diferencia < 0 ? 'text-danger' : ($r->diferencia > 0 ? 'text-warning' : 'text-success') }}">
                                            $ {{ number_format($r->diferencia, 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($r->estado == 0)
                                        <div class="btn-group btn-group-sm">
                                            <button
                                                class="btn btn-secondary btn-ver-caja"
                                                data-id="{{ $r->codigo_caja }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetalleCaja"
                                                title="Ver detalle">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                            <a href="{{ route('cajas.ticket-cierre', $r->codigo_caja) }}"
                                               target="_blank"
                                               class="btn btn-primary"
                                               title="Imprimir ticket de cierre">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="16" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle me-1"></i>
                                    No se encontraron cierres de caja para los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($reportes->count() > 0)
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="7">TOTALES (cierres)</td>
                                <td class="text-end">$ {{ number_format($reportes->where('estado', 0)->sum('monto_sistema'), 2) }}</td>
                                <td class="text-end">$ {{ number_format($reportes->where('estado', 0)->sum('total_efectivo'), 2) }}</td>
                                <td class="text-end">$ {{ number_format($reportes->where('estado', 0)->sum('total_tarjeta'), 2) }}</td>
                                <td class="text-end">$ {{ number_format($reportes->where('estado', 0)->sum('total_transferencia'), 2) }}</td>
                                <td class="text-end">$ {{ number_format($totalEgresos, 2) }}</td>
                                <td class="text-end">$ {{ number_format($totalFisico, 2) }}</td>
                                <td class="text-end">$ {{ number_format($totalIngresos, 2) }}</td>
                                <td class="text-end {{ $totalDiferencia < 0 ? 'text-danger' : '' }}">
                                    $ {{ number_format($totalDiferencia, 2) }}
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

{{-- MODAL DETALLE CAJA --}}
<div class="modal fade" id="modalDetalleCaja" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fa-solid fa-cash-register me-2"></i>
                    Detalle de Cierre de Caja
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h6 class="text-muted text-uppercase mb-2">Movimientos por forma de pago</h6>
                <table class="table table-bordered text-center align-middle mb-4">
                    <thead class="table-light">
                        <tr>
                            <th>Efectivo</th>
                            <th>Tarjeta</th>
                            <th>Transferencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="modal_efectivo" class="fs-5 fw-bold">—</td>
                            <td id="modal_tarjeta" class="fs-5 fw-bold">—</td>
                            <td id="modal_transferencia" class="fs-5 fw-bold">—</td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="text-muted text-uppercase mb-2">Cierre</h6>
                <table class="table table-bordered text-center align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Esperado</th>
                            <th>Contado</th>
                            <th>Diferencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="modal_esperado" class="fs-5 fw-bold">—</td>
                            <td id="modal_contado" class="fs-5 fw-bold">—</td>
                            <td id="modal_diferencia" class="fs-5 fw-bold">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#tablaCaja').DataTable({
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Todos']],
        scrollX: true,
        autoWidth: false,
        responsive: true,
        order: [[0, 'desc']],
        language: {
            lengthMenu: 'Mostrar _MENU_ registros',
            zeroRecords: 'No se encontraron resultados',
            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
            infoEmpty: 'Sin registros',
            infoFiltered: '(filtrado de _MAX_ registros totales)',
            search: 'Buscar:',
            paginate: { first: 'Primero', last: 'Último', next: 'Siguiente', previous: 'Anterior' }
        }
    });
});

document.addEventListener('click', function (e) {
    if (e.target.closest('.btn-ver-caja')) {
        let btn = e.target.closest('.btn-ver-caja');
        let cajaId = btn.dataset.id;

        fetch(`/cajas/${cajaId}/detalle`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            let efectivo      = parseFloat(data.total_efectivo || 0);
            let tarjeta       = parseFloat(data.total_tarjeta || 0);
            let transferencia = parseFloat(data.total_transferencia || 0);
            let esperado      = parseFloat(data.total_esperado || 0);
            let contado       = parseFloat(data.total_contado || 0);
            let diferencia    = contado - esperado;

            document.getElementById('modal_efectivo').textContent      = '$ ' + efectivo.toFixed(2);
            document.getElementById('modal_tarjeta').textContent       = '$ ' + tarjeta.toFixed(2);
            document.getElementById('modal_transferencia').textContent = '$ ' + transferencia.toFixed(2);
            document.getElementById('modal_esperado').textContent      = '$ ' + esperado.toFixed(2);
            document.getElementById('modal_contado').textContent       = '$ ' + contado.toFixed(2);

            let difEl = document.getElementById('modal_diferencia');
            difEl.textContent = '$ ' + diferencia.toFixed(2);
            difEl.className = 'fs-5 fw-bold ' + (diferencia < 0 ? 'text-danger' : (diferencia > 0 ? 'text-warning' : 'text-success'));
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'No se pudo cargar el detalle de la caja', 'error');
        });
    }
});
</script>
@endpush
