@extends('template')

@section('title','Balance de Comprobación')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-balance-scale me-1"></i>
        Balance de Comprobación - Julio 2026
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>

                <tr>
                    <th>Código</th>
                    <th>Cuenta Contable</th>
                    <th>Debe</th>
                    <th>Haber</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>1.01.01</td>
                    <td>Caja</td>
                    <td>$184,00</td>
                    <td></td>
                </tr>

                <tr>
                    <td>1.01.02</td>
                    <td>Bancos</td>
                    <td>$49.062,68</td>
                    <td></td>
                </tr>

                <tr>
                    <td>1.01.03</td>
                    <td>Clientes</td>
                    <td>$845,60</td>
                    <td></td>
                </tr>

                <tr>
                    <td>1.01.04</td>
                    <td>Inventarios</td>
                    <td>$1.087,50</td>
                    <td></td>
                </tr>

                <tr>
                    <td>1.01.05</td>
                    <td>IVA Crédito Tributario</td>
                    <td>$180,00</td>
                    <td></td>
                </tr>

                <tr>
                    <td>2.01.01</td>
                    <td>Proveedores</td>
                    <td></td>
                    <td>$630,00</td>
                </tr>

                <tr>
                    <td>2.01.02</td>
                    <td>IVA por Pagar</td>
                    <td></td>
                    <td>$134,30</td>
                </tr>

                <tr>
                    <td>3.01</td>
                    <td>Capital</td>
                    <td></td>
                    <td>$50.000,00</td>
                </tr>

                <tr>
                    <td>4.01</td>
                    <td>Ventas</td>
                    <td></td>
                    <td>$895,30</td>
                </tr>

                <tr>
                    <td>5.01</td>
                    <td>Costo de Ventas</td>
                    <td>$112,50</td>
                    <td></td>
                </tr>

                <tr>
                    <td>5.02</td>
                    <td>Gastos Administrativos</td>
                    <td>$187,32</td>
                    <td></td>
                </tr>

            </tbody>

            <tfoot>

                <tr class="table-secondary fw-bold">

                    <td colspan="2" class="text-end">
                        TOTALES
                    </td>

                    <td>$51.659,60</td>

                    <td>$51.659,60</td>

                </tr>

            </tfoot>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush