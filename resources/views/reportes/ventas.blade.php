@extends('template')

@section('title','cotizaciones')

@section('content')

<div class="container-fluid px-4">

    {{-- ========================================================= --}}
    {{-- ENCABEZADO --}}
    {{-- ========================================================= --}}

    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">

        <div>
            <h1 class="mb-1">
                <i class="fa-solid fa-chart-column me-2"></i>
                Reporte de Ventas
            </h1>

            <div class="text-muted">
                Consulta de ventas por sucursal, comprobante y período
            </div>
        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- FILTROS --}}
    {{-- ========================================================= --}}

    <div class="card mb-4">

        <div class="card-header">
            <i class="fas fa-filter me-1"></i>
            Filtros
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('reportes.ventas') }}">

                <div class="row g-3">

                    {{-- ========================= --}}
                    {{-- SUCURSAL --}}
                    {{-- ========================= --}}

                    <div class="col-md-4">

                        <label for="sucursal_id"
                               class="form-label">
                            Sucursal
                        </label>

                        <select name="sucursal_id" id="sucursal_id" class="form-control">

                            {{-- TODAS --}}
                            <option value="todas"
                                {{ $sucursalId === 'todas' ? 'selected' : '' }}>
                                Todas
                            </option>

                            {{-- DEFAULT PRIMERO --}}
                            @if($defaultSucursal)
                                <option value="{{ $defaultSucursal->id }}"
                                    {{ (string) $sucursalId === (string) $defaultSucursal->id ? 'selected' : '' }}>
                                    {{ $defaultSucursal->sucursal }} (Principal)
                                </option>
                            @endif

                            {{-- RESTO --}}
                            @foreach($otrasSucursales as $sucursal)
                                <option value="{{ $sucursal->id }}"
                                    {{ (string) $sucursalId === (string) $sucursal->id ? 'selected' : '' }}>
                                    {{ $sucursal->sucursal }}
                                </option>
                            @endforeach

                        </select>

                    </div>


                    {{-- ========================= --}}
                    {{-- COMPROBANTE --}}
                    {{-- ========================= --}}

                    <div class="col-md-4">

                        <label for="comprobante_id"
                               class="form-label">
                            Tipo de comprobante
                        </label>

                        <select name="comprobante_id"
                                id="comprobante_id"
                                class="form-select">

                            <option value="0"
                                {{ $comprobanteId === 0 ? 'selected' : '' }}>
                                Todos
                            </option>

                            @foreach($comprobantes as $comprobante)

                                <option value="{{ $comprobante->id }}"
                                    {{ $comprobanteId === (int) $comprobante->id ? 'selected' : '' }}>

                                    {{ $comprobante->tipo_comprobante }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- ========================= --}}
                    {{-- DESDE --}}
                    {{-- ========================= --}}

                    <div class="col-md-2">

                        <label for="desde"
                               class="form-label">
                            Desde
                        </label>

                        <input type="date"
                               name="desde"
                               id="desde"
                               class="form-control"
                               value="{{ $desde }}">

                    </div>


                    {{-- ========================= --}}
                    {{-- HASTA --}}
                    {{-- ========================= --}}

                    <div class="col-md-2">

                        <label for="hasta"
                               class="form-label">
                            Hasta
                        </label>

                        <input type="date"
                               name="hasta"
                               id="hasta"
                               class="form-control"
                               value="{{ $hasta }}">

                    </div>

                </div>


                {{-- ========================= --}}
                {{-- BOTONES --}}
                {{-- ========================= --}}

                <div class="mt-4 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fas fa-search me-1"></i>
                        Consultar

                    </button>

                    <a href="{{ route('reportes.ventas.excel', request()->query()) }}"
                        class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i>
                        Exportar Excel
                    </a>

                    <a href="{{ route('reportes.ventas') }}"
                       class="btn btn-outline-secondary">

                        <i class="fas fa-eraser me-1"></i>
                        Limpiar

                    </a>

                </div>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- RESUMEN --}}
    {{-- ========================================================= --}}

    <div class="row g-3 mb-4">


        {{-- TOTAL VENTAS --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-start border-primary border-4 h-100">

                <div class="card-body">

                    <div class="text-muted small">
                        TOTAL VENTAS
                    </div>

                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalVentas, 2, '.', ',') }}
                    </div>

                    <div class="small text-muted">
                        {{ $cantidadVentas }} documento(s)
                    </div>

                </div>

            </div>

        </div>


        {{-- FACTURAS --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-start border-success border-4 h-100">

                <div class="card-body">

                    <div class="text-muted small">
                        FACTURAS
                    </div>

                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalFacturas, 2, '.', ',') }}
                    </div>

                    <div class="small text-muted">
                        {{ $cantidadFacturas }} documento(s)
                    </div>

                </div>

            </div>

        </div>


        {{-- RECIBOS --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-start border-warning border-4 h-100">

                <div class="card-body">

                    <div class="text-muted small">
                        RECIBOS DE COBRO
                    </div>

                    <div class="fs-4 fw-bold">
                        $ {{ number_format($totalRecibos, 2, '.', ',') }}
                    </div>

                    <div class="small text-muted">
                        {{ $cantidadRecibos }} documento(s)
                    </div>

                </div>

            </div>

        </div>


        {{-- PROMEDIO --}}

        <div class="col-xl-3 col-md-6">

            <div class="card border-start border-info border-4 h-100">

                <div class="card-body">

                    <div class="text-muted small">
                        PROMEDIO POR VENTA
                    </div>

                    <div class="fs-4 fw-bold">

                        $ {{ number_format(
                            $cantidadVentas > 0
                                ? $totalVentas / $cantidadVentas
                                : 0,
                            2,
                            '.',
                            ','
                        ) }}

                    </div>

                    <div class="small text-muted">
                        Promedio del período
                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- TABLA --}}
    {{-- ========================================================= --}}

    <div class="card mb-4">

        <div class="card-header">

            <i class="fas fa-table me-1"></i>

            Detalle de Ventas

            <span class="badge bg-secondary float-end">
                {{ $cantidadVentas }} registros
            </span>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       id="tablaVentas">

                    <thead class="table-light">

                        <tr>

                            <th>Fecha</th>

                            <th>Comprobante</th>

                            <th>Número</th>

                            <th>Cliente</th>

                            <th>Sucursal</th>

                            <th>Usuario</th>

                            <th class="text-end">
                                Total
                            </th>

                            <th class="text-center">
                                Acción
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($ventas as $venta)

                            <tr>

                                {{-- FECHA --}}

                                <td>
                                    {{ optional($venta->fecha_hora)->format('d/m/Y H:i') }}
                                </td>


                                {{-- COMPROBANTE --}}

                                <td>

                                    {{ $venta->comprobante->tipo_comprobante ?? 'N/A' }}

                                </td>


                                {{-- NÚMERO --}}

                                <td>

                                    {{ $venta->numero_comprobante }}

                                </td>


                                {{-- CLIENTE --}}

                                <td>

                                    {{ $venta->cliente->persona->razon_social ?? 'N/A' }}

                                </td>


                                {{-- SUCURSAL --}}

                                <td>

                                    {{ $venta->sucursal->sucursal ?? 'N/A' }}

                                </td>


                                {{-- USUARIO --}}

                                <td>

                                    {{ $venta->user->name ?? 'N/A' }}

                                </td>


                                {{-- TOTAL --}}

                                <td class="text-end fw-semibold">

                                    $ {{ number_format(
                                        (float) $venta->total,
                                        2,
                                        '.',
                                        ','
                                    ) }}

                                </td>


                                {{-- ACCIÓN --}}

                                <td class="text-center">

                                    <a href="{{ route('ventas.show', $venta->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Ver venta">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center text-muted py-4">

                                    <i class="fas fa-info-circle me-1"></i>

                                    No se encontraron ventas para los filtros seleccionados.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>


                    @if($cantidadVentas > 0)

                        <tfoot>

                            <tr>

                                <th colspan="6"
                                    class="text-end">

                                    TOTAL:

                                </th>

                                <th class="text-end">

                                    $ {{ number_format(
                                        $totalVentas,
                                        2,
                                        '.',
                                        ','
                                    ) }}

                                </th>

                                <th></th>

                            </tr>

                        </tfoot>

                    @endif

                </table>

            </div>

        </div>

    </div>

</div>

@endsection