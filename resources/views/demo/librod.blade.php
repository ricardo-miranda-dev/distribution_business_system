@extends('template')

@section('title','Libro Diario')

@push('css')

@endpush

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-book-open me-1"></i>
        Libro Diario - Farmacias San Isidro
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Comprobante</th>
                    <th>Cuenta</th>
                    <th>Debe</th>
                    <th>Haber</th>
                    <th>Concepto</th>
                </tr>
            </thead>

            <tbody>

                <!-- Asiento 1 -->
                <tr>
                    <td>01/07/2026</td>
                    <td>CI-001</td>
                    <td>1.01.02 - Bancos</td>
                    <td>$50.000,00</td>
                    <td></td>
                    <td>Constitución de capital inicial</td>
                </tr>

                <tr>
                    <td>01/07/2026</td>
                    <td>CI-001</td>
                    <td>3.01 - Capital</td>
                    <td></td>
                    <td>$50.000,00</td>
                    <td>Constitución de capital inicial</td>
                </tr>

                <!-- Asiento 2 -->

                <tr>
                    <td>02/07/2026</td>
                    <td>FAC-45871</td>
                    <td>1.01.04 - Inventarios</td>
                    <td>$1.200,00</td>
                    <td></td>
                    <td>Compra medicamentos Difare S.A.</td>
                </tr>

                <tr>
                    <td>02/07/2026</td>
                    <td>FAC-45871</td>
                    <td>1.01.05 - IVA Crédito Tributario</td>
                    <td>$180,00</td>
                    <td></td>
                    <td>IVA compra medicamentos</td>
                </tr>

                <tr>
                    <td>02/07/2026</td>
                    <td>FAC-45871</td>
                    <td>2.01.01 - Proveedores</td>
                    <td></td>
                    <td>$1.380,00</td>
                    <td>Compra medicamentos Difare S.A.</td>
                </tr>

                <!-- Asiento 3 -->

                <tr>
                    <td>03/07/2026</td>
                    <td>FAC-000324</td>
                    <td>1.01.01 - Caja</td>
                    <td>$184,00</td>
                    <td></td>
                    <td>Venta medicamentos cliente mostrador</td>
                </tr>

                <tr>
                    <td>03/07/2026</td>
                    <td>FAC-000324</td>
                    <td>4.01 - Ventas</td>
                    <td></td>
                    <td>$160,00</td>
                    <td>Venta medicamentos cliente mostrador</td>
                </tr>

                <tr>
                    <td>03/07/2026</td>
                    <td>FAC-000324</td>
                    <td>2.01.02 - IVA por Pagar</td>
                    <td></td>
                    <td>$24,00</td>
                    <td>IVA generado en venta</td>
                </tr>

                <!-- Asiento 4 -->

                <tr>
                    <td>03/07/2026</td>
                    <td>CV-000324</td>
                    <td>5.01 - Costo de Ventas</td>
                    <td>$112,50</td>
                    <td></td>
                    <td>Salida de inventario por venta</td>
                </tr>

                <tr>
                    <td>03/07/2026</td>
                    <td>CV-000324</td>
                    <td>1.01.04 - Inventarios</td>
                    <td></td>
                    <td>$112,50</td>
                    <td>Salida de inventario por venta</td>
                </tr>

                <!-- Asiento 5 -->

                <tr>
                    <td>06/07/2026</td>
                    <td>FAC-000325</td>
                    <td>1.01.03 - Clientes</td>
                    <td>$845,60</td>
                    <td></td>
                    <td>Venta Hospital Municipal Ambato</td>
                </tr>

                <tr>
                    <td>06/07/2026</td>
                    <td>FAC-000325</td>
                    <td>4.01 - Ventas</td>
                    <td></td>
                    <td>$735,30</td>
                    <td>Venta Hospital Municipal Ambato</td>
                </tr>

                <tr>
                    <td>06/07/2026</td>
                    <td>FAC-000325</td>
                    <td>2.01.02 - IVA por Pagar</td>
                    <td></td>
                    <td>$110,30</td>
                    <td>IVA generado en venta</td>
                </tr>

                <!-- Asiento 6 -->

                <tr>
                    <td>07/07/2026</td>
                    <td>CE-2045</td>
                    <td>5.02 - Gastos Administrativos</td>
                    <td>$187,32</td>
                    <td></td>
                    <td>Pago energía eléctrica</td>
                </tr>

                <tr>
                    <td>07/07/2026</td>
                    <td>CE-2045</td>
                    <td>1.01.02 - Bancos</td>
                    <td></td>
                    <td>$187,32</td>
                    <td>Pago energía eléctrica</td>
                </tr>

                <!-- Asiento 7 -->

                <tr>
                    <td>09/07/2026</td>
                    <td>EG-000041</td>
                    <td>2.01.01 - Proveedores</td>
                    <td>$750,00</td>
                    <td></td>
                    <td>Pago parcial proveedor Quifatex S.A.</td>
                </tr>

                <tr>
                    <td>09/07/2026</td>
                    <td>EG-000041</td>
                    <td>1.01.02 - Bancos</td>
                    <td></td>
                    <td>$750,00</td>
                    <td>Pago parcial proveedor Quifatex S.A.</td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush