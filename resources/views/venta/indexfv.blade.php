@extends('template')

@section('title','ventas')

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
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-info-circle"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
<div class="container-fluid px-4">
                        <h1 class="mt-4">Ventas</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
                            <li class="breadcrumb-item active">Ventas</li>
                        </ol>
                        @can('crear-venta')
                        <div class="mb-4">
                            <a href="{{route('ventas.create')}}">
                                <button type="button" class="btn btn-primary">Añadir nuevo registro</button>
                            </a>
                        </div>
                        @endcan 
                        
                           <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Tabla Facturas
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple"  class="table table-striped ">
                                    <thead>
                                        <tr>
                                            
                                            <th>Comprobante</th>                                        
                                            <th>Cliente</th>
                                            <th>Fecha y hora</th>
                                            <th>Usuario</th>
                                            <th>Total</th>
                                            <th>Acción</th>                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ventas as $item)
                                        @if(strtolower($item->comprobante->tipo_comprobante) === 'factura')
                                        <tr>
                                            <td>
                                                <p class="fw-semibold mb-1">{{strtoupper($item->comprobante->tipo_comprobante)}}</p>
                                                <p class="text-muted mb-0">{{$item->numero_comprobante}}</p>
                                                @if(strtolower($item->comprobante->tipo_comprobante) === 'factura' && ($item->estado_api === 'ERROR'|| is_null($item->estado_api)))
                                                    <!--   <a href="{{ route('ventas.reintentar', $item->id) }}" 
                                                    class="btn btn-primary"
                                                    title="Retry sending invoice"
                                                    onclick="window.location.href=this.href; return false;">
                                                        <i class="fa-solid fa-rotate"></i>
                                                    </a>-->
                                                @endif
                                                @php
                                                    $tipo = strtolower($item->comprobante?->tipo_comprobante ?? '');
                                                    $ce = $item->comprobanteElectronico;
                                                    $estadoCe = $ce?->estado;
                                                    $puedeAccionar = $tipo === 'factura'
                                                        && $item->estado_api !== 'OK'
                                                        && !($ce?->estaAutorizado() ?? false);
                                                @endphp

                                                @if($tipo === 'factura')
                                                    @if($item->estado_api === 'OK' || $ce?->estaAutorizado())
                                                        <span class="badge bg-success" title="Autorizada por el SRI">
                                                            <i class="fa-solid fa-check"></i> Autorizada
                                                        </span>
                                                    @elseif($puedeAccionar)
                                                        <a href="{{ route('ventas.factura-electronica', $item->id) }}"
                                                        class="btn btn-primary"
                                                        title="{{ $ce ? 'Consultar autorizacion en el SRI' : 'Facturar electronicamente' }}">
                                                            <i class="fa-solid fa-rotate"></i>
                                                            @if(!$ce)
                                                                Facturar
                                                            @elseif($ce->estado === 'rechazado')
                                                                Ver error
                                                            @else
                                                                Consultar
                                                            @endif
                                                        </a>
                                                    @endif
                                                @endif
                                            </td>
                                            <td>
                                                <p class="fw-semibold mb-1">{{ucfirst($item->cliente->persona->tipo_persona)}}</p>
                                                <p class="text-muted mb-0">{{$item->cliente->persona->razon_social}}</p>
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
                                                    <a href="{{ route('ventas.pdfA4', $item->id) }}" 
                                                        target="_blank" 
                                                        class="btn btn-danger"
                                                        
                                                         >
                                                        <i class="fa-solid fa-file-pdf"></i> PDF
                                                    </a>
                                                    <!-- onclick="window.open('{{ route('ventas.pdf', $item->id) }}', '_blank')" -->
                                                    @can('mostrar-venta')
                                                    <a href="{{ route('ventas.show', $item) }}" class="btn btn-secondary d-flex align-items-center justify-content-center">
                                                        Ver
                                                    </a>
                                                    @endcan
                                                    @can('eliminar-venta')
                                                    @if($item->estado==1)
                                                    <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$item->id}}">Anular</button>
                                                    @else
                                                    <!--<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal-{{$item->id}}">Restaurar</button>-->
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
                                                        <form action='{{route('ventas.destroy',['venta' => $item->id])}}' method="post">
                                                            @method('DELETE')
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger">Confirmar</button> 
                                                        </form>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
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
@if(session('venta_pdf_id'))
<script>
    window.open("{{ route('ventas.pdf', session('venta_pdf_id')) }}", "_blank");
</script>
@endif
@if(session('venta_pdfA4_id'))
<script>
    window.open("{{ route('ventas.pdfA4', session('venta_pdfA4_id')) }}", "_blank");
</script>
@endif
@endpush





