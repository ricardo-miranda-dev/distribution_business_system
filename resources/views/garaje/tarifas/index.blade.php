@extends('template')
@section('title','Tarifas')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
@if(session('success'))<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:@json(session('success')),timer:2000,showConfirmButton:false}));</script>@endif
<div class="container-fluid px-4">
    <h1 class="mt-4">Tarifas</h1>
    <ol class="breadcrumb mb-4"><li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li><li class="breadcrumb-item active">Tarifas</li></ol>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTar" onclick="nuevaTar()"><i class="fa-solid fa-plus me-1"></i> Nueva tarifa</button>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> Listado</div>
        <div class="card-body">
            <table id="tablaTar" class="table table-striped">
                <thead><tr><th>Nombre</th><th>Tipo</th><th>Valor/h</th><th>Tolerancia</th><th>Fracción mín</th><th>Horario</th><th>Prioridad</th><th>Activa</th><th>Acción</th></tr></thead>
                <tbody>
                    @foreach($tarifas as $t)
                    <tr>
                        <td>{{ $t->nombre }}</td>
                        <td>{{ $t->tipoVehiculo?->nombre ?? 'Todos' }}</td>
                        <td>${{ number_format($t->valor_hora, 2) }}</td>
                        <td>{{ $t->minutos_tolerancia }} min</td>
                        <td>{{ $t->fraccion_minima_horas }} h</td>
                        <td>{{ $t->esNocturna() ? substr($t->hora_inicio,0,5).'-'.substr($t->hora_fin,0,5) : 'Todo día' }}</td>
                        <td>{{ $t->prioridad }}</td>
                        <td>@if($t->activa)<span class="badge bg-success">Sí</span>@else<span class="badge bg-secondary">No</span>@endif</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick='editarTar(@json($t))'>Editar</button>
                            <form action="{{ route('garaje.tarifas.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desactivar?')">@csrf @method('DELETE')<button class="btn btn-sm btn-warning">Desactivar</button></form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formTar" method="POST">
                @csrf <div id="methodTar"></div>
                <div class="modal-header"><h5 class="modal-title" id="tituloTar">Nueva tarifa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">Nombre:</label><input name="nombre" id="tarNombre" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Tipo vehículo:</label>
                            <select name="tipo_vehiculo_id" id="tarTipo" class="form-select">
                                <option value="">Todos</option>
                                @foreach(\App\Models\TipoVehiculo::activos()->get() as $t)<option value="{{$t->id}}">{{$t->nombre}}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label">Valor/hora $:</label><input type="number" step="0.01" name="valor_hora" id="tarValor" class="form-control" required></div>
                        <div class="col-md-3"><label class="form-label">Tolerancia (min):</label><input type="number" name="minutos_tolerancia" id="tarTol" class="form-control" value="10" required></div>
                        <div class="col-md-3"><label class="form-label">Fracción mín (h):</label><input type="number" name="fraccion_minima_horas" id="tarFrac" class="form-control" value="1" required></div>
                        <div class="col-md-3"><label class="form-label">Prioridad:</label><input type="number" name="prioridad" id="tarPrior" class="form-control" value="0"></div>
                        <div class="col-md-4"><label class="form-label">Hora inicio (opc):</label><input type="time" name="hora_inicio" id="tarIni" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Hora fin (opc):</label><input type="time" name="hora_fin" id="tarFin" class="form-control"></div>
                        <div class="col-md-4"><label class="form-label">Activa:</label><select name="activa" id="tarActiva" class="form-select"><option value="1">Sí</option><option value="0">No</option></select></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button><button type="submit" class="btn btn-primary">Guardar</button></div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$('#tablaTar').DataTable({language:{search:"Buscar:",lengthMenu:"Mostrar _MENU_",info:"_START_-_END_ de _TOTAL_",zeroRecords:"Sin resultados",paginate:{first:"Primero",last:"Último",next:"Siguiente",previous:"Anterior"}}});
function nuevaTar(){
    document.getElementById('tituloTar').textContent = 'Nueva tarifa';
    document.getElementById('formTar').action = "{{ route('garaje.tarifas.store') }}";
    document.getElementById('methodTar').innerHTML = '';
    ['tarNombre','tarValor','tarIni','tarFin'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('tarTipo').value = '';
    document.getElementById('tarTol').value = 10;
    document.getElementById('tarFrac').value = 1;
    document.getElementById('tarPrior').value = 0;
    document.getElementById('tarActiva').value = '1';
}
function editarTar(t){
    document.getElementById('tituloTar').textContent = 'Editar tarifa';
    document.getElementById('formTar').action = '/garaje/tarifas/' + t.id;
    document.getElementById('methodTar').innerHTML = '@method("PATCH")';
    document.getElementById('tarNombre').value = t.nombre;
    document.getElementById('tarTipo').value = t.tipo_vehiculo_id || '';
    document.getElementById('tarValor').value = t.valor_hora;
    document.getElementById('tarTol').value = t.minutos_tolerancia;
    document.getElementById('tarFrac').value = t.fraccion_minima_horas;
    document.getElementById('tarPrior').value = t.prioridad;
    document.getElementById('tarIni').value = t.hora_inicio || '';
    document.getElementById('tarFin').value = t.hora_fin || '';
    document.getElementById('tarActiva').value = t.activa ? '1' : '0';
    new bootstrap.Modal(document.getElementById('modalTar')).show();
}
</script>
@endpush