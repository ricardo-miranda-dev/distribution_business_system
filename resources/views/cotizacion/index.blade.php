@extends('template')

@section('title','cotizaciones')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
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
                        <h1 class="mt-4">Cotizaciones</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
                            <li class="breadcrumb-item active">Cotizaciones</li>
                        </ol>
                        @can('crear-venta')
                        <div class="mb-4">
                            <a href="{{route('cotizaciones.create')}}">
                                <button type="button" class="btn btn-primary">Añadir nuevo registro</button>
                            </a>
                        </div>
                        @endcan 
                        
                           <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Tabla Cotizaciones
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple"  class="table table-striped ">
                                    <thead>
                                        <tr>
                                            
                                            <th>Comprobante</th>                                        
                                            <th>Cliente</th>
                                            <th>Clasificación</th>
                                            <th>Estado</th>
                                            <th>Fecha&nbsp;registro</th>
                                            <th>Usuario</th>
                                            <th>Total</th>
                                            <th>Acción</th>                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cotizaciones as $item)
                                        <tr>
                                            <td>
                                                <p class="fw-semibold mb-1">{{strtoupper($item->comprobante->tipo_comprobante)}}</p>
                                                <p class="text-muted mb-0">{{$item->numero_comprobante}}</p>
                                                @if($item->estado == 1 ||$item->estado == 2)
                                                    <a href="{{ route('cotizaciones.consolidar', $item->id) }}" 
                                                    class="btn btn-primary"
                                                    title="Convertir a Venta"
                                                    onclick="window.location.href=this.href; return false;">
                                                        <i class="fa-solid fa-rotate"></i>
                                                    </a>
                                                @endif
                                                
                                            </td>
                                            <td>
                                                <p class="fw-semibold mb-1">{{ucfirst($item->cliente->persona->tipo_persona)}}</p>
                                                <p class="text-muted mb-0">{{$item->cliente->persona->razon_social}}</p>
                                            </td>
                                            <td>
                                                <p class=" mb-1">{{ucfirst($item->clasificacion)}}</p>
                                                
                                            </td>
                                            <td>
                                                @if($item->estado==1)
                                                <span class="fw-bolder p-1 rounded bg-primary text-white">Activo</span>
                                                @elseif($item->estado==2)
                                                <span class="fw-bolder p-1 rounded bg-info text-white">Convertido a Venta</span>
                                                @else
                                                 <span class="fw-bolder p-1 rounded bg-danger text-white">Eliminado</span>
                                                @endif 
                                            </td>
                                            <td>
                                                {{
                                                    \Carbon\Carbon::parse($item->fecha_hora)->format('d-m-Y').' '.   
                                                    \Carbon\Carbon::parse($item->fecha_hora)->format('H:i')
                                                }}
                                            </td>
                                            <td>{{$item->user->name}}</td> 
                                            <td>{{$item->total}}</td>                                      
                                            
                                            <td>
                                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                    <a href="{{ route('cotizaciones.pdf', $item->id) }}" 
                                                        target="_blank" 
                                                        class="btn btn-danger">
                                                        <i class="fa-solid fa-file-pdf"></i> PDF
                                                    </a>
                                                    @can('mostrar-venta')
                                                    <a href="{{ route('cotizaciones.show', $item) }}" class="btn btn-secondary d-flex align-items-center justify-content-center">
                                                        Ver
                                                    </a>
                                                    @endcan
                                                    @can('eliminar-venta')
                                                    @if($item->estado==1)
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$item->id}}">Anular</button>
                                                    @elseif($item->estado==0)
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$item->id}}">Restaurar</button>
                                                    @endif 
                                                    @endcan                                                    
                                                </div>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="confirmModal-{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                      <h1 class="modal-title fs-5" id="exampleModalLabel">Mensaje de confirmación</h1>
                                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                     
                                                      {{'¿Seguro que quieres eliminar el registro? ' }}
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                        <form action='{{route('cotizaciones.destroy',['cotizacione' => $item->id])}}' method="post">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#datatablesSimple').DataTable({

        // CONFIGURACIÓN REAL
        "lengthMenu": [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Todos"]
        ],

        scrollX: true,
        autoWidth: false,
        responsive: true,
        "autoWidth": false,
        "responsive": true,
        "order": [[0, "desc"]],

        // TEXTOS
        "language": {
            "lengthMenu": "Mostrar _MENU_ registros",
            "zeroRecords": "No se encontraron resultados",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
            "infoEmpty": "Sin registros",
            "infoFiltered": "(filtrado de _MAX_ registros totales)",
            "search": "Buscar:",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        }

    });
});
</script>
@if(session('cot_pdf_id'))
<script>
    window.open("{{ route('cotizaciones.pdf', session('cot_pdf_id')) }}", "_blank");
</script>
@endif
@endpush





