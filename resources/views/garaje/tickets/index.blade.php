@extends('template')
@section('title','Tickets')

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tickets</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Tickets</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> Historial de tickets</div>
        <div class="card-body">
            <table id="tablaTickets" class="table table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Placa</th>
                        <th>Tipo</th>
                        <th>Ingreso</th>
                        <th>Salida</th>
                        <th>Horas</th>
                        <th>Total</th>
                        <th>Método</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $t)
                    <tr>
                        <td>{{ $t->codigo_barras }}</td>
                        <td>{{ $t->placa }}</td>
                        <td>{{ $t->tipoVehiculo?->nombre }}</td>
                        <td>{{ $t->fecha_hora_ingreso->format('d-m-Y H:i') }}</td>
                        <td>{{ $t->fecha_hora_salida?->format('d-m-Y H:i') ?? '—' }}</td>
                        <td>{{ $t->horas_cobradas ?? '—' }}</td>
                        <td>{{ $t->total !== null ? '$'.number_format($t->total,2) : '—' }}</td>
                        <td>{{ $t->metodo_pago_legible }}</td>
                        <td>
                            @if($t->estado==='abierto') <span class="badge bg-warning text-dark">Abierto</span>
                            @elseif($t->estado==='cerrado') <span class="badge bg-success">Cerrado</span>
                            @else <span class="badge bg-danger">Anulado</span> @endif
                        </td>
                        <td>
                            <a href="{{ route('garaje.tickets.show', $t) }}" class="btn btn-sm btn-secondary">Ver</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$('#tablaTickets').DataTable({
    language:{ search:"Buscar:", lengthMenu:"Mostrar _MENU_ registros",
        info:"Mostrando _START_ a _END_ de _TOTAL_", infoEmpty:"Sin registros",
        zeroRecords:"No se encontraron resultados",
        paginate:{first:"Primero",last:"Último",next:"Siguiente",previous:"Anterior"} },
    order:[[0,"desc"]], responsive:true
});
</script>
@endpush