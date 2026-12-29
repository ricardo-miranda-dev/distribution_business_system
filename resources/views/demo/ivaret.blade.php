@extends('template')

@section('title','IVA y Retenciones')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-percent me-1"></i>
        IVA y Retenciones - Julio 2026
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>

                <tr>
                    <th>Documento</th>
                    <th>Tipo</th>
                    <th>Tercero</th>
                    <th>Base Imponible</th>
                    <th>IVA</th>
                    <th>Retención</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>FAC-45871</td>
                    <td>Compra</td>
                    <td>Difare S.A.</td>
                    <td>$1.200,00</td>
                    <td>$180,00</td>
                    <td>$0,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            IVA Crédito
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>FAC-000324</td>
                    <td>Venta</td>
                    <td>Cliente Mostrador</td>
                    <td>$160,00</td>
                    <td>$24,00</td>
                    <td>$0,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">
                            IVA Débito
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>FAC-000325</td>
                    <td>Venta</td>
                    <td>Hospital Municipal Ambato</td>
                    <td>$735,30</td>
                    <td>$110,30</td>
                    <td>$22,06</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Retenido
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>RET-00125</td>
                    <td>Retención</td>
                    <td>Quifatex S.A.</td>
                    <td>$850,00</td>
                    <td>$127,50</td>
                    <td>$12,75</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">
                            Emitida
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>RET-00126</td>
                    <td>Retención</td>
                    <td>Acromax Laboratorio</td>
                    <td>$640,00</td>
                    <td>$96,00</td>
                    <td>$9,60</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">
                            Emitida
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>FAC-000343</td>
                    <td>Venta</td>
                    <td>Hospital Municipal Ambato</td>
                    <td>$1.622,09</td>
                    <td>$243,31</td>
                    <td>$48,66</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">
                            Retenido
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>FAC-77548</td>
                    <td>Compra</td>
                    <td>Bayer Ecuador</td>
                    <td>$2.196,43</td>
                    <td>$263,57</td>
                    <td>$26,36</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            IVA Crédito
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>RET-00127</td>
                    <td>Retención</td>
                    <td>Laboratorios LIFE</td>
                    <td>$785,45</td>
                    <td>$117,82</td>
                    <td>$11,78</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">
                            Emitida
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush