@extends('template')

@section('title','Sucursales')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" type="text/css" />
@endpush

@section('content')
@if(session('success'))
<script>
    let message = "{{session('success')}}";
    const Toast = Swal.mixin({
      toast: true,
      position: "top-end",
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
    });
    Toast.fire({
      icon: "success",
      title: message
    });
</script>
@endif
<div class="container-fluid px-4">
    <h1 class="mt-4">Sucursales</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Sucursales</li>
    </ol>

    <div class="mb-4">
        <a href="{{route('sucursales.create')}}" class="btn btn-primary">
             Nueva Sucursal
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Tabla Sucursales
        </div>
        <div class="card-body">
            <table id="datatablesSimple"  class="table table-striped ">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Emisión</th>
                        <th>RUC</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($sucursales as $sucursal)
                    <tr>
                        <td>{{$sucursal->id}}</td>
                        <td>{{$sucursal->sucursal}}</td>
                        <td>{{$sucursal->matriz}}</td>
                        <td>{{$sucursal->ruc}}</td>
                        <td>{{$sucursal->correo}}</td>
                        <td>{{$sucursal->telefono}}</td>
                        <td>
                            @if($sucursal->estado==1)
                            <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                            @else
                                <span class="fw-bolder p-1 rounded bg-danger text-white">Eliminado</span>
                            @endif 
                        </td>
                        <td>
                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                            <form action="{{route('sucursales.edit',['sucursale' =>$sucursal])}}" method="get">
<!--                             @csrf-->
                                <button type="submit" class="btn btn-info">Editar</button>                                                        
                            </form>
                            
                            @if($sucursal->estado==1)
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$sucursal->id}}">Eliminar</button>
                            @else
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$sucursal->id}}">Restaurar</button>
                            @endif
                            </div>                      
                        </td>
                    </tr>
                    <div class="modal fade" id="confirmModal-{{$sucursal->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    
                                    {{$sucursal->estado == 1 ? '¿Seguro que quieres eliminar esta sucursal? ':'¿Seguro que quieres restaurar esta sucursal? ' }}
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <form action='{{route('sucursales.destroy',['sucursale' => $sucursal->id])}}' method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Confirmar</button> 
                                    </form>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection
@push('js')

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2" ></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
@endpush