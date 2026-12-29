@extends('template')

@section('title','Crear Sucursal')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Crear Sucursal</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{route('sucursales.index')}}">Sucursales</a></li>
        <li class="breadcrumb-item active">Crear</li>
    </ol>

    <div class="container w-100 border border-3 border-primary rounded p-4 mt-3">
        <form action="{{route('sucursales.store')}}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Emisor</label>
                    <input type="text" name="emisor" class="form-control" value="{{old('emisor')}}">
                    @error('emisor')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">RUC</label>
                    <input type="text" name="ruc" class="form-control" value="{{old('ruc')}}">
                    @error('ruc')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Punto de emisión</label>
                    <input type="text" name="matriz" class="form-control" value="{{old('matriz')}}">
                    @error('matriz')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sucursal</label>
                    <input type="text" name="sucursal" class="form-control" value="{{old('sucursal')}}">
                    @error('sucursal')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correo" class="form-control" value="{{old('correo')}}">
                    @error('correo')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{old('telefono')}}">
                    @error('telefono')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lleva contabilidad</label>
                    <select name="lleva_cont" class="form-select">
                        <option value="" >Seleccione</option>
                        <option value="no" {{old('lleva_cont')=='no'?'selected':''}}>NO</option>
                        <option value="si" {{old('lleva_cont')=='si'?'selected':''}}>SI</option>
                        
                    </select>
                    @error('lleva_cont')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                    @error('estado')
                        <small class="text-danger">{{'* '.$message}}</small>
                    @enderror
                </div>

                <div class="col-md-12">
                    <button class="btn btn-primary">Guardar</button>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection