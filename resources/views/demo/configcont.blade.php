@extends('template')

@section('title','Configuración Contable')

@push('css')

@endpush

@section('content')

<div class="card mb-4">

    <div class="card-header">
        <i class="fas fa-cogs me-1"></i>
        Configuración Contable
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>

                <tr>
                    <th>Parámetro</th>
                    <th>Cuenta Contable</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>Caja Principal</td>
                    <td>1.01.01 - Caja</td>
                    <td>Cuenta utilizada para registrar cobros en efectivo.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Bancos</td>
                    <td>1.01.02 - Bancos</td>
                    <td>Cuenta utilizada para movimientos bancarios.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Clientes</td>
                    <td>1.01.03 - Clientes</td>
                    <td>Cartera generada por ventas a crédito.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Inventarios</td>
                    <td>1.01.04 - Inventarios</td>
                    <td>Cuenta utilizada para el inventario de medicamentos.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>IVA Crédito Tributario</td>
                    <td>1.01.05 - IVA Crédito Tributario</td>
                    <td>IVA generado en las compras.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Proveedores</td>
                    <td>2.01.01 - Proveedores</td>
                    <td>Cuenta utilizada para obligaciones con proveedores.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>IVA por Pagar</td>
                    <td>2.01.02 - IVA por Pagar</td>
                    <td>IVA generado en ventas.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Ventas</td>
                    <td>4.01 - Ventas</td>
                    <td>Cuenta utilizada para registrar ingresos por ventas.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Costo de Ventas</td>
                    <td>5.01 - Costo de Ventas</td>
                    <td>Cuenta utilizada para la salida automática del inventario.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

                <tr>
                    <td>Gastos Administrativos</td>
                    <td>5.02 - Gastos Administrativos</td>
                    <td>Cuenta predeterminada para gastos operativos.</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-primary text-white">
                            Configurado
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-info btn-sm">Editar</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection

@push('js')

@endpush