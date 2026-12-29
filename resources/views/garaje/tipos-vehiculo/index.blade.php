@extends('template')
@section('title','Tipos de Vehículo')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
@if(session('success'))<script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'success',title:@json(session('success')),timer:2000,showConfirmButton:false}));</script>@endif
<div class="container-fluid px-4">
    <h1 class="mt-4">Tipos de Vehículo</h1>
    <ol class="breadcrumb mb-4"><li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li><li class="breadcrumb-item active">Tipos de Vehículo</li></ol>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTipo" onclick="nuevoTipo()"><i class="fa-solid fa-plus me-1"></i> Nuevo tipo</button>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-table me-1"></i> Listado</div>
        <div class="card-body">
            <table id="tablaTipos" class="table table-striped">
                <thead><tr><th>Código</th><th>Nombre</th><th>Cubículos</th><th>Tarifas</th><th>Activo</th><th>Acción</th></tr></thead>
                <tbody>
                    @foreach($tipos as $t)
                    <tr>
                        <td>{{ $t->codigo }}</td>
                        <td>{{ $t->nombre }}</td>
                        <td>{{ $t->cubiculos_count }}</td>
                        <td>{{ $t->tarifas_count }}</td>
                        <td>@if($t->activo)<span class="badge bg-success">Sí</span>@else<span class="badge bg-secondary">No</span>@endif</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick='editarTipo(@json($t))'>Editar</button>
                            <form action="{{ route('garaje.tipos-vehiculo.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Cambiar estado?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-{{ $t->activo?'danger':'success' }}">{{ $t->activo?'Desactivar':'Activar' }}</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTipo" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formTipo" method="POST">
                @csrf
                <div id="methodField"></div>
                <div class="modal-header"><h5 class="modal-title" id="modalTitulo">Nuevo tipo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Código:</label><input name="codigo" id="inpCodigo" class="form-control text-uppercase" required maxlength="10"></div>
                    <div class="mb-3"><label class="form-label">Nombre:</label><input name="nombre" id="inpNombre" class="form-control" required maxlength="50"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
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
$('#tablaTipos').DataTable({language:{search:"Buscar:",lengthMenu:"Mostrar _MENU_",info:"_START_-_END_ de _TOTAL_",zeroRecords:"Sin resultados",paginate:{first:"Primero",last:"Último",next:"Siguiente",previous:"Anterior"}}});

function nuevoTipo(){
    document.getElementById('modalTitulo').textContent = 'Nuevo tipo';
    document.getElementById('formTipo').action = "{{ route('garaje.tipos-vehiculo.store') }}";
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('inpCodigo').value = '';
    document.getElementById('inpNombre').value = '';
    document.getElementById('inpCodigo').readOnly = false;
}
function editarTipo(t){
    document.getElementById('modalTitulo').textContent = 'Editar tipo';
    document.getElementById('formTipo').action = '/garaje/tipos-vehiculo/' + t.id;
    document.getElementById('methodField').innerHTML = '@method("PATCH")';
    document.getElementById('inpCodigo').value = t.codigo;
    document.getElementById('inpNombre').value = t.nombre;
    new bootstrap.Modal(document.getElementById('modalTipo')).show();
}
</script>
@endpush