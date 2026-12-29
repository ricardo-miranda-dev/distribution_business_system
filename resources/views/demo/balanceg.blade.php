@extends('template')

@section('title','Balance General')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-landmark me-1"></i>
        Balance General
        <small class="float-end">
            Farmacias San Isidro<br>
            Al 31/07/2026
        </small>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tbody>

                <!-- ================= ACTIVO ================= -->

                <tr class="table-primary">
                    <th colspan="2">
                        ACTIVO
                    </th>
                </tr>

                <tr class="table-secondary">
                    <th colspan="2">
                        Activo Corriente
                    </th>
                </tr>

                <tr>
                    <td>1.01.01 - Caja</td>
                    <td class="text-end">$184,00</td>
                </tr>

                <tr>
                    <td>1.01.02 - Bancos</td>
                    <td class="text-end">$49.062,68</td>
                </tr>

                <tr>
                    <td>1.01.03 - Clientes</td>
                    <td class="text-end">$845,60</td>
                </tr>

                <tr>
                    <td>1.01.04 - Inventarios</td>
                    <td class="text-end">$1.087,50</td>
                </tr>

                <tr>
                    <td>1.01.05 - IVA Crédito Tributario</td>
                    <td class="text-end">$180,00</td>
                </tr>

                <tr class="table-light fw-bold">
                    <td>TOTAL ACTIVO CORRIENTE</td>
                    <td class="text-end">$51.359,78</td>
                </tr>

                <tr class="table-secondary">
                    <th colspan="2">
                        Activo No Corriente
                    </th>
                </tr>

                <tr>
                    <td>1.02.01 - Propiedad, Planta y Equipo</td>
                    <td class="text-end">$0,00</td>
                </tr>

                <tr class="table-light fw-bold">
                    <td>TOTAL ACTIVO NO CORRIENTE</td>
                    <td class="text-end">$0,00</td>
                </tr>

                <tr class="table-success fw-bold">
                    <td>TOTAL ACTIVO</td>
                    <td class="text-end">$51.359,78</td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                </tr>

                <!-- ================= PASIVO ================= -->

                <tr class="table-primary">
                    <th colspan="2">
                        PASIVO
                    </th>
                </tr>

                <tr class="table-secondary">
                    <th colspan="2">
                        Pasivo Corriente
                    </th>
                </tr>

                <tr>
                    <td>2.01.01 - Proveedores</td>
                    <td class="text-end">$630,00</td>
                </tr>

                <tr>
                    <td>2.01.02 - IVA por Pagar</td>
                    <td class="text-end">$134,30</td>
                </tr>

                <tr class="table-light fw-bold">
                    <td>TOTAL PASIVO</td>
                    <td class="text-end">$764,30</td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                </tr>

                <!-- ================= PATRIMONIO ================= -->

                <tr class="table-primary">
                    <th colspan="2">
                        PATRIMONIO
                    </th>
                </tr>

                <tr>
                    <td>3.01 - Capital</td>
                    <td class="text-end">$50.000,00</td>
                </tr>

                <tr>
                    <td>Utilidad del Ejercicio</td>
                    <td class="text-end">$595,48</td>
                </tr>

                <tr class="table-light fw-bold">
                    <td>TOTAL PATRIMONIO</td>
                    <td class="text-end">$50.595,48</td>
                </tr>

                <tr class="table-success fw-bold" style="font-size:17px;">
                    <td>TOTAL PASIVO + PATRIMONIO</td>
                    <td class="text-end">$51.359,78</td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush