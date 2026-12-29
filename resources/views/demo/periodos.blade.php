@extends('template')

@section('title','Períodos Contables')

@push('css')

@endpush

@section('content')

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-calendar-alt me-1"></i>
        Tabla Períodos Contables
    </div>

    <div class="card-body">

        <table id="datatablesSimple" class="table table-striped">

            <thead>
                <tr>
                    <th>Período</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Ejercicio</th>
                    <th>Estado</th>
                    <th>Fecha Cierre</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Enero 2026</td>
                    <td>01/01/2026</td>
                    <td>31/01/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/02/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Febrero 2026</td>
                    <td>01/02/2026</td>
                    <td>28/02/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/03/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Marzo 2026</td>
                    <td>01/03/2026</td>
                    <td>31/03/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/04/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Abril 2026</td>
                    <td>01/04/2026</td>
                    <td>30/04/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/05/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Mayo 2026</td>
                    <td>01/05/2026</td>
                    <td>31/05/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/06/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Junio 2026</td>
                    <td>01/06/2026</td>
                    <td>30/06/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-secondary text-white">Cerrado</span>
                    </td>
                    <td>01/07/2026</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Julio 2026</td>
                    <td>01/07/2026</td>
                    <td>31/07/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-success text-white">Abierto</span>
                    </td>
                    <td>--</td>
                    <td>
                        <button class="btn btn-info btn-sm">Ver</button>
                    </td>
                </tr>

                <tr>
                    <td>Agosto 2026</td>
                    <td>01/08/2026</td>
                    <td>31/08/2026</td>
                    <td>2026</td>
                    <td>
                        <span class="fw-bolder p-1 rounded bg-warning text-dark">Pendiente Apertura</span>
                    </td>
                    <td>--</td>
                    <td>
                        <button class="btn btn-secondary btn-sm" disabled>Bloqueado</button>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>
</div>

@endsection

@push('js')

@endpush