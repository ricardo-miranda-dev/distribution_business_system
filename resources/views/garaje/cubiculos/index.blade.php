@extends('template')
@section('title','Cubículos')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
@if(session('success'))<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:@json(session('success')),timer:2000,showConfirmButton:false}));</script>@endif
@if(session('error'))<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'error',title:@json(session('error'))}));</script>@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Cubículos</h1>
    <ol class="breadcrumb mb-4"><li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li><li class="breadcrumb-item active">Cubículos</li></ol>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCub" onclick="nuevoCub()"><i class="fa-solid fa-plus me-1"></i> Nuevo cubículo</button>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> Listado ({{ $cubiculos->count() }})</div>
        <div class="card-body">
            <table id="tablaCub" class="table table-striped">
                <thead><tr><th>Código</th><th>Zona</th><th>Tipo</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    @foreach($cubiculos as $c)
                    <tr>
                        <td>{{ $c->codigo }}</td>
                        <td>{{ $c->zona }}</td>
                        <td>{{ $c->tipoVehiculo?->nombre ?? 'Cualquiera' }}</td>
                        <td>
                            @if($c->estado==='libre') <span class="badge bg-success">Libre</span>
                            @elseif($c->estado==='ocupado') <span class="badge bg-danger">Ocupado</span>
                            @else <span class="badge bg-warning text-dark">Mant.</span> @endif
                        </td>
                        <td><button class="btn btn-sm btn-info" onclick='editarCub(@json($c))'>Editar</button></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCub" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formCub" method="POST">
                @csrf <div id="methodCub"></div>
                <div class="modal-header"><h5 class="modal-title" id="tituloCub">Nuevo cubículo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Código:</label><input name="codigo" id="cubCodigo" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Zona:</label><input name="zona" id="cubZona" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Tipo vehículo:</label>
                        <select name="tipo_vehiculo_id" id="cubTipo" class="form-select">
                            <option value="">Cualquiera</option>
                            @foreach(\App\Models\TipoVehiculo::activos()->get() as $t)
                                <option value="{{$t->id}}">{{$t->nombre}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Estado:</label>
                        <select name="estado" id="cubEstado" class="form-select">
                            <option value="libre">Libre</option><option value="ocupado">Ocupado</option><option value="mantenimiento">Mantenimiento</option>
                        </select>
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
$('#tablaCub').DataTable({language:{search:"Buscar:",lengthMenu:"Mostrar _MENU_",info:"_START_-_END_ de _TOTAL_",zeroRecords:"Sin resultados",paginate:{first:"Primero",last:"Último",next:"Siguiente",previous:"Anterior"}}});
function nuevoCub(){
    document.getElementById('tituloCub').textContent = 'Nuevo cubículo';
    document.getElementById('formCub').action = "{{ route('garaje.cubiculos.store') }}";
    document.getElementById('methodCub').innerHTML = '';
    ['cubCodigo','cubZona'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('cubTipo').value = '';
    document.getElementById('cubEstado').value = 'libre';
    document.getElementById('cubCodigo').readOnly = false;
}
function editarCub(c){
    document.getElementById('tituloCub').textContent = 'Editar cubículo';
    document.getElementById('formCub').action = '/garaje/cubiculos/' + c.id;
    document.getElementById('methodCub').innerHTML = '@method("PATCH")';
    document.getElementById('cubCodigo').value = c.codigo;
    document.getElementById('cubZona').value = c.zona || '';
    document.getElementById('cubTipo').value = c.tipo_vehiculo_id || '';
    document.getElementById('cubEstado').value = c.estado;
    new bootstrap.Modal(document.getElementById('modalCub')).show();
}
</script>
@endpush