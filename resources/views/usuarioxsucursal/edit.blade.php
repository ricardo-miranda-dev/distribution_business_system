@extends('template')

@section('title','Editar Usuario - Sucursal')

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Asignación</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{route('usuariosxsucursales.index')}}">Usuario - Sucursales</a></li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>

    <div class="container w-100 border border-3 border-primary rounded p-4 mt-3">
        <form action="{{route('usuariosxsucursales.update',['usuariosxsucursale' => $usuariosxsucursale])}}" method="POST">
            @method('PATCH')
            @csrf

            <div class="row g-3">

                
                <div class="col-md-6">
                    <label class="form-label">Usuario</label>
                    <select data-live-search="true" class="form-control selectpicker" name="user_id">
                        @foreach($users as $user)
                        @if($user->id>=15)
                            <option value="{{$user->id}}"
                                {{old('user_id',$usuariosxsucursale->user_id)==$user->id?'selected':''}}>
                                {{$user->name}}
                            </option>
                        @endif
                        @endforeach
                    </select>
                    @error('user_id')
                    <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                
                <div class="col-md-6">
                    <label class="form-label">Sucursal</label>
                    <select data-live-search="true" class="form-control selectpicker" name="sucursal_id">
                        @foreach($sucursales as $sucursal)
                            <option value="{{$sucursal->id}}"
                                {{old('sucursal_id',$usuariosxsucursale->sucursal_id)==$sucursal->id?'selected':''}}>
                                {{$sucursal->sucursal}}
                            </option>
                        @endforeach
                    </select>
                    @error('sucursal_id')
                    <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                
                <div class="col-md-6">
                    <label class="form-label">¿Es default?</label>
                    <select class="form-select" name="es_default">
                        <option value="0" {{old('es_default',$usuariosxsucursale->es_default)==0?'selected':''}}>NO</option>
                        <option value="1" {{old('es_default',$usuariosxsucursale->es_default)==1?'selected':''}}>SI</option>
                    </select>
                    @error('es_default')
                    <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-12">
                    <button class="btn btn-primary">Actualizar</button>
                    <button type="reset" class="btn btn-secondary">Resetear</button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>

<script>
$(document).ready(function () {
    $('.selectpicker').selectpicker();
});
</script>
@endpush