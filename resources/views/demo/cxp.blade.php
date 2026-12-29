@extends('template')

@section('title','Cuentas por Pagar')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-hand-holding-usd me-1"></i>
        Tabla Cuentas por Pagar
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>

                <tr>
                    <th>Factura</th>
                    <th>Proveedor</th>
                    <th>Fecha Emisión</th>
                    <th>Fecha Vencimiento</th>
                    <th>Saldo</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>FAC-45871</td>

                    <td>Difare S.A.</td>

                    <td>02/07/2026</td>

                    <td>01/08/2026</td>

                    <td>$630,00</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Pago Parcial
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-87452</td>

                    <td>Quifatex S.A.</td>

                    <td>05/07/2026</td>

                    <td>04/08/2026</td>

                    <td>$1.845,20</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Pendiente
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-11234</td>

                    <td>Acromax Laboratorio</td>

                    <td>08/07/2026</td>

                    <td>07/08/2026</td>

                    <td>$945,70</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Pendiente
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-77548</td>

                    <td>Bayer Ecuador</td>

                    <td>11/07/2026</td>

                    <td>10/08/2026</td>

                    <td>$2.460,00</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Pendiente
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-32198</td>

                    <td>Bagó Ecuador</td>

                    <td>14/07/2026</td>

                    <td>13/08/2026</td>

                    <td>$0,00</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">
                            Pagada
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-98541</td>

                    <td>Laboratorios LIFE</td>

                    <td>18/07/2026</td>

                    <td>17/08/2026</td>

                    <td>$785,45</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Pendiente
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-74126</td>

                    <td>Laboratorios Leterago</td>

                    <td>21/07/2026</td>

                    <td>20/08/2026</td>

                    <td>$1.356,90</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-danger text-white">
                            Vencida
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

                <tr>

                    <td>FAC-63251</td>

                    <td>Pharmabrand S.A.</td>

                    <td>25/07/2026</td>

                    <td>24/08/2026</td>

                    <td>$568,40</td>

                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Pendiente
                        </span>
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm">
                            Ver
                        </button>
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush