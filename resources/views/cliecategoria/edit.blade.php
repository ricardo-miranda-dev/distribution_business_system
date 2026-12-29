@extends('template')

@section('title','Editar Categoría')

@push('css')

@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Categorías de Clientes</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{route('cliecategorias.index')}}">Categorías de Clientes</a></li>
        <li class="breadcrumb-item active">Editar categorías de clientes</li>
    </ol>
</div>
<div class="container w-100 border border-3 border-primary rounded p-4 mt-3">
    <form action="{{route('cliecategorias.update',['cliecategoria'=>$cliecategoria])}}" method='post'>
        @method('PATCH')
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for='nombre' class="form-label">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="{{old('nombre',$cliecategoria->nombre)}}">
                @error('nombre')
                <small class="text-danger">{{'* '.$message}}</small>
                @enderror
            </div>
            <div class="col-md-12">
                <label for='descripcion' class="form-label">Descripción:</label>
                <textarea  name="descripcion"  id="descripcion" rows="3" class="form-control" >{{old('descripcion',$cliecategoria->descripcion)}}</textarea>
                @error('descripcion')
                <small class="text-danger">{{'* '.$message}}</small>
                @enderror
            </div> 
            <div class="col-md-12">
                <button  type="submit" class="btn btn-primary">Actualizar</button>
                <button  type="reset" class="btn btn-secondary">Resetear</button>
            </div> 
        </div>
    </form>
</div>
@endsection

@push('js')

@endpush