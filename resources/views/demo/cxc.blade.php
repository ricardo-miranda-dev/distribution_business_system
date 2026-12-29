@extends('template')

@section('title','Cuentas por Cobrar')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-file-invoice-dollar me-1"></i>
        Tabla Cuentas por Cobrar
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>

                <tr>
                    <th>Factura</th>
                    <th>Cliente</th>
                    <th>Fecha Emisión</th>
                    <th>Fecha Vencimiento</th>
                    <th>Saldo</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>FAC-000325</td>

                    <td>Hospital Municipal Ambato</td>

                    <td>06/07/2026</td>

                    <td>05/08/2026</td>

                    <td>$845,60</td>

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

                    <td>FAC-000331</td>

                    <td>Clínica Tungurahua</td>

                    <td>10/07/2026</td>

                    <td>09/08/2026</td>

                    <td>$1.245,80</td>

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

                    <td>FAC-000337</td>

                    <td>Centro Médico La Merced</td>

                    <td>14/07/2026</td>

                    <td>13/08/2026</td>

                    <td>$642,15</td>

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

                    <td>FAC-000340</td>

                    <td>Dispensario San José</td>

                    <td>16/07/2026</td>

                    <td>15/08/2026</td>

                    <td>$398,25</td>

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

                    <td>FAC-000343</td>

                    <td>Hospital Municipal Ambato</td>

                    <td>18/07/2026</td>

                    <td>17/08/2026</td>

                    <td>$1.865,40</td>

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

                    <td>FAC-000347</td>

                    <td>Clínica Tungurahua</td>

                    <td>21/07/2026</td>

                    <td>20/08/2026</td>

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

                    <td>FAC-000352</td>

                    <td>Centro Médico La Merced</td>

                    <td>24/07/2026</td>

                    <td>23/08/2026</td>

                    <td>$725,90</td>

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

                    <td>FAC-000358</td>

                    <td>Fundación Salud y Vida</td>

                    <td>27/07/2026</td>

                    <td>26/08/2026</td>

                    <td>$980,35</td>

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