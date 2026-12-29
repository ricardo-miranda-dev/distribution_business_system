@extends('template')

@section('title','Asientos Contables')

@push('css')

@endpush

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-book me-1"></i>
        Tabla Asientos Contables
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>
                <tr>
                    <th>N°</th>
                    <th>Fecha</th>
                    <th>Concepto</th>
                    <th>Comprobante</th>
                    <th>Debe</th>
                    <th>Haber</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>AST-000001</td>
                    <td>01/07/2026</td>
                    <td>Constitución de capital inicial</td>
                    <td>CI-001</td>
                    <td>$50.000,00</td>
                    <td>$50.000,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000002</td>
                    <td>02/07/2026</td>
                    <td>Compra de medicamentos a Difare S.A.</td>
                    <td>FAC-45871</td>
                    <td>$1.380,00</td>
                    <td>$1.380,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000003</td>
                    <td>03/07/2026</td>
                    <td>Venta medicamentos cliente mostrador</td>
                    <td>FAC-000324</td>
                    <td>$184,00</td>
                    <td>$184,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000004</td>
                    <td>04/07/2026</td>
                    <td>Registro costo de venta medicamentos</td>
                    <td>CV-000324</td>
                    <td>$112,50</td>
                    <td>$112,50</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000005</td>
                    <td>06/07/2026</td>
                    <td>Venta a crédito Hospital Municipal Ambato</td>
                    <td>FAC-000325</td>
                    <td>$845,60</td>
                    <td>$845,60</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000006</td>
                    <td>07/07/2026</td>
                    <td>Pago servicio de energía eléctrica</td>
                    <td>CE-2045</td>
                    <td>$187,32</td>
                    <td>$187,32</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000007</td>
                    <td>09/07/2026</td>
                    <td>Pago parcial proveedor Quifatex S.A.</td>
                    <td>EG-000041</td>
                    <td>$750,00</td>
                    <td>$750,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000008</td>
                    <td>12/07/2026</td>
                    <td>Depósito de ventas en Banco Pichincha</td>
                    <td>DEP-0712</td>
                    <td>$2.450,00</td>
                    <td>$2.450,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000009</td>
                    <td>15/07/2026</td>
                    <td>Pago nómina administrativa</td>
                    <td>NOM-001</td>
                    <td>$2.980,00</td>
                    <td>$2.980,00</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Contabilizado</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

                <tr>
                    <td>AST-000010</td>
                    <td>18/07/2026</td>
                    <td>Declaración IVA período Julio 2026</td>
                    <td>SRI-0726</td>
                    <td>$538,70</td>
                    <td>$538,70</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">Pendiente</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver Detalle</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush