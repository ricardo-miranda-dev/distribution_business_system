@extends('template')

@section('title','Centros de Costo')

@push('css')

@endpush

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-building me-1"></i>
        Tabla Centros de Costo
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Centro de Costo</th>
                    <th>Responsable</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>CC-001</td>
                    <td>Administración</td>
                    <td>Ricardo Miranda</td>
                    <td>Gestión administrativa y financiera de Farmacias San Isidro.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-002</td>
                    <td>Farmacia Principal</td>
                    <td>María Fernanda López</td>
                    <td>Operación y ventas del punto principal de atención.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-003</td>
                    <td>Bodega</td>
                    <td>Carlos Herrera</td>
                    <td>Recepción, almacenamiento y despacho de medicamentos e insumos.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-004</td>
                    <td>Compras</td>
                    <td>Andrea Paredes</td>
                    <td>Negociación y abastecimiento con proveedores farmacéuticos.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-005</td>
                    <td>Ventas Institucionales</td>
                    <td>Patricio Morales</td>
                    <td>Ventas a hospitales, clínicas y centros médicos.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-006</td>
                    <td>Logística</td>
                    <td>Jorge Vinueza</td>
                    <td>Distribución de pedidos y control de entregas.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-007</td>
                    <td>Marketing</td>
                    <td>Daniela Salazar</td>
                    <td>Campañas publicitarias y fidelización de clientes.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>CC-008</td>
                    <td>Sucursal Norte</td>
                    <td>Paola Núñez</td>
                    <td>Operación comercial de la sucursal ubicada al norte de la ciudad.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">En Implementación</span>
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