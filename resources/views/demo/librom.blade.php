@extends('template')

@section('title','Libro Mayor')

@push('css')

@endpush

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-book me-1"></i>
        Libro Mayor - Farmacias San Isidro
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cuenta Contable</th>
                    <th>Debe</th>
                    <th>Haber</th>
                    <th>Saldo</th>
                    <th>Naturaleza</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1.01.01</td>
                    <td>Caja</td>
                    <td>$184,00</td>
                    <td>$0,00</td>
                    <td>$184,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>1.01.02</td>
                    <td>Bancos</td>
                    <td>$50.000,00</td>
                    <td>$937,32</td>
                    <td>$49.062,68</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>1.01.03</td>
                    <td>Clientes</td>
                    <td>$845,60</td>
                    <td>$0,00</td>
                    <td>$845,60</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>1.01.04</td>
                    <td>Inventarios</td>
                    <td>$1.200,00</td>
                    <td>$112,50</td>
                    <td>$1.087,50</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>1.01.05</td>
                    <td>IVA Crédito Tributario</td>
                    <td>$180,00</td>
                    <td>$0,00</td>
                    <td>$180,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>2.01.01</td>
                    <td>Proveedores</td>
                    <td>$750,00</td>
                    <td>$1.380,00</td>
                    <td>$630,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-danger text-white">Acreedor</span>
                    </td>
                </tr>

                <tr>
                    <td>2.01.02</td>
                    <td>IVA por Pagar</td>
                    <td>$0,00</td>
                    <td>$134,30</td>
                    <td>$134,30</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-danger text-white">Acreedor</span>
                    </td>
                </tr>

                <tr>
                    <td>3.01</td>
                    <td>Capital</td>
                    <td>$0,00</td>
                    <td>$50.000,00</td>
                    <td>$50.000,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-danger text-white">Acreedor</span>
                    </td>
                </tr>

                <tr>
                    <td>4.01</td>
                    <td>Ventas</td>
                    <td>$0,00</td>
                    <td>$895,30</td>
                    <td>$895,30</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-danger text-white">Acreedor</span>
                    </td>
                </tr>

                <tr>
                    <td>5.01</td>
                    <td>Costo de Ventas</td>
                    <td>$112,50</td>
                    <td>$0,00</td>
                    <td>$112,50</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

                <tr>
                    <td>5.02</td>
                    <td>Gastos Administrativos</td>
                    <td>$187,32</td>
                    <td>$0,00</td>
                    <td>$187,32</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Deudor</span>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush