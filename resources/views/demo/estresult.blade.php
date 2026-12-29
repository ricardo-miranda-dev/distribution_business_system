@extends('template')

@section('title','Estado de Resultados')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-chart-line me-1"></i>
        Estado de Resultados
        <small class="float-end">
            Farmacias San Isidro<br>
            Del 01/07/2026 al 31/07/2026
        </small>
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tbody>

                <tr class="table-primary">
                    <th colspan="2">
                        INGRESOS OPERACIONALES
                    </th>
                </tr>

                <tr>
                    <td>
                        4.01 - Ventas
                    </td>
                    <td class="text-end">
                        $895,30
                    </td>
                </tr>

                <tr class="table-light fw-bold">
                    <td>
                        TOTAL INGRESOS
                    </td>
                    <td class="text-end">
                        $895,30
                    </td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                </tr>

                <tr class="table-primary">
                    <th colspan="2">
                        COSTOS
                    </th>
                </tr>

                <tr>
                    <td>
                        5.01 - Costo de Ventas
                    </td>
                    <td class="text-end">
                        ($112,50)
                    </td>
                </tr>

                <tr class="table-secondary fw-bold">
                    <td>
                        UTILIDAD BRUTA
                    </td>
                    <td class="text-end">
                        $782,80
                    </td>
                </tr>

                <tr>
                    <td colspan="2"></td>
                </tr>

                <tr class="table-primary">
                    <th colspan="2">
                        GASTOS OPERACIONALES
                    </th>
                </tr>

                <tr>
                    <td>
                        5.02 - Gastos Administrativos
                    </td>
                    <td class="text-end">
                        ($187,32)
                    </td>
                </tr>

                <tr>
                    <td>
                        5.03 - Gastos de Ventas
                    </td>
                    <td class="text-end">
                        $0,00
                    </td>
                </tr>

                <tr class="table-success fw-bold">

                    <td style="font-size:18px;">
                        UTILIDAD NETA DEL EJERCICIO
                    </td>

                    <td class="text-end" style="font-size:18px;">
                        $595,48
                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush