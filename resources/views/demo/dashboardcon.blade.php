@extends('template')

@section('title','Dashboard Contable')

@push('css')

@endpush

@section('content')

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Activos
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    $51.359,78
                </div>

            </div>

        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-danger shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                    Pasivos
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    $764,30
                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-success shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Patrimonio
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    $50.595,48
                </div>

            </div>

        </div>

    </div>

    <div class="col-xl-3 col-md-6 mb-4">

        <div class="card border-left-warning shadow h-100 py-2">

            <div class="card-body">

                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Utilidad del Ejercicio
                </div>

                <div class="h4 mb-0 font-weight-bold text-gray-800">
                    $595,48
                </div>

            </div>

        </div>

    </div>

</div>


<div class="row">

    <div class="col-lg-8">

        <div class="card shadow mb-4">

            <div class="card-header">

                <h6 class="m-0 font-weight-bold text-primary">

                    Resumen Financiero

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tbody>

                        <tr>

                            <td>Total Activos</td>

                            <td class="text-end">
                                $51.359,78
                            </td>

                        </tr>

                        <tr>

                            <td>Total Pasivos</td>

                            <td class="text-end">
                                $764,30
                            </td>

                        </tr>

                        <tr>

                            <td>Total Patrimonio</td>

                            <td class="text-end">
                                $50.595,48
                            </td>

                        </tr>

                        <tr>

                            <td>Ventas del período</td>

                            <td class="text-end">
                                $895,30
                            </td>

                        </tr>

                        <tr>

                            <td>Costo de Ventas</td>

                            <td class="text-end">
                                $112,50
                            </td>

                        </tr>

                        <tr>

                            <td>Gastos Administrativos</td>

                            <td class="text-end">
                                $187,32
                            </td>

                        </tr>

                        <tr class="table-success fw-bold">

                            <td>
                                Utilidad Neta
                            </td>

                            <td class="text-end">

                                $595,48

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card shadow mb-4">

            <div class="card-header">

                <h6 class="m-0 font-weight-bold text-primary">

                    Indicadores

                </h6>

            </div>

            <div class="card-body">

                <table class="table">

                    <tr>

                        <td>Asientos Contables</td>

                        <td class="text-end">
                            7
                        </td>

                    </tr>

                    <tr>

                        <td>Período</td>

                        <td class="text-end">
                            Julio 2026
                        </td>

                    </tr>

                    <tr>

                        <td>Centros de Costo</td>

                        <td class="text-end">
                            8
                        </td>

                    </tr>

                    <tr>

                        <td>Cuentas por Cobrar</td>

                        <td class="text-end">
                            $6.703,45
                        </td>

                    </tr>

                    <tr>

                        <td>Cuentas por Pagar</td>

                        <td class="text-end">
                            $8.591,65
                        </td>

                    </tr>

                    <tr>

                        <td>IVA Crédito</td>

                        <td class="text-end">
                            $180,00
                        </td>

                    </tr>

                    <tr>

                        <td>IVA por Pagar</td>

                        <td class="text-end">
                            $134,30
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>


<div class="row">

    <div class="col-lg-6">

        <div class="card shadow mb-4">

            <div class="card-header">

                <h6 class="m-0 font-weight-bold text-primary">

                    Estado del Sistema Contable

                </h6>

            </div>

            <div class="card-body">

                <table class="table">

                    <tr>

                        <td>Período Contable</td>

                        <td>
                            <span class="badge bg-success">
                                Abierto
                            </span>
                        </td>

                    </tr>

                    <tr>

                        <td>Plan de Cuentas</td>

                        <td>
                            <span class="badge bg-success">
                                Configurado
                            </span>
                        </td>

                    </tr>

                    <tr>

                        <td>Configuración Contable</td>

                        <td>
                            <span class="badge bg-success">
                                Completa
                            </span>
                        </td>

                    </tr>

                    <tr>

                        <td>Libro Diario</td>

                        <td>
                            <span class="badge bg-success">
                                Actualizado
                            </span>
                        </td>

                    </tr>

                    <tr>

                        <td>Libro Mayor</td>

                        <td>
                            <span class="badge bg-success">
                                Actualizado
                            </span>
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="card shadow mb-4">

            <div class="card-header">

                <h6 class="m-0 font-weight-bold text-primary">

                    Últimos Movimientos

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-sm">

                    <tr>

                        <td>09/07/2026</td>

                        <td>Pago a Quifatex S.A.</td>

                        <td class="text-end">
                            $750,00
                        </td>

                    </tr>

                    <tr>

                        <td>07/07/2026</td>

                        <td>Pago Energía Eléctrica</td>

                        <td class="text-end">
                            $187,32
                        </td>

                    </tr>

                    <tr>

                        <td>06/07/2026</td>

                        <td>Venta Hospital Municipal</td>

                        <td class="text-end">
                            $845,60
                        </td>

                    </tr>

                    <tr>

                        <td>03/07/2026</td>

                        <td>Venta Mostrador</td>

                        <td class="text-end">
                            $184,00
                        </td>

                    </tr>

                    <tr>

                        <td>02/07/2026</td>

                        <td>Compra Difare S.A.</td>

                        <td class="text-end">
                            $1.380,00
                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@push('js')

@endpush