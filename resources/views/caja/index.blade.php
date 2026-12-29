@extends('template')

@section('title','Caja Diaria')

@push('css')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" type="text/css" />
@endpush

@section('content')

@if(session('success'))
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000
    });

    Toast.fire({
        icon: "success",
        title: "{{ session('success') }}"
    });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: "{{ session('error') }}"
    });
</script>
@endif

<div class="container-fluid px-4">
    <h1 class="mt-4">Caja Diaria</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Caja</li>
    </ol>
    <div class="row">
        <div class="col-md-12 mb-4">
            <label class="form-label">Sucursal:</label>

            <select name="sucursal_id" id="sucursal_id" class="form-control">

                {{-- DEFAULT PRIMERO --}}
                @if($defaultSucursal)
                    <option value="{{ $defaultSucursal->id }}" selected>
                        {{ $defaultSucursal->sucursal }} (Principal)
                    </option>
                @endif

                {{-- RESTO --}}
                @foreach($otrasSucursales as $sucursal)
                    <option value="{{ $sucursal->id }}">
                        {{ $sucursal->sucursal }}
                    </option>
                @endforeach

            </select>

            @error('sucursal_id')
                <small class='text-danger'>{{ '*'.$message }}</small>
            @enderror
        </div>
    </div>
    <!-- BOTONES -->
    <div class="mb-4 d-flex gap-2">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalApertura">
            Abrir Caja
        </button>

        <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalCierre">
            Cerrar Caja
        </button>
    </div>

    <!-- TABLA -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Historial de Cajas
        </div>
        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sucursal</th>
                        <th>Fecha&nbsp;Apertura</th>
                        <th>Responsable&nbsp;Apertura</th>
                        <th>Fecha&nbsp;Cierre</th>
                        <th>Responsable&nbsp;Cierre</th>
                        <th>Estado</th>
                        <th>Efectivo</th>
                        <th>Tarjeta</th>
                        <th>Transferencia</th>
                        <th>Esperado</th>
                        <th>Contado</th>
                        <th>Diferencia</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($cajas as $caja)
                    <tr>
                        <td>{{$caja->id}}</td>

                        <td>{{$caja->sucursal->sucursal ?? '-'}}</td>

                        <td>{{$caja->fecha_apertura}}</td>

                        <td>{{$caja->usuarioApertura->name ?? '-'}}</td>

                        <td>{{$caja->fecha_cierre ?? '-'}}</td>

                        <td>{{$caja->usuarioCierre->name ?? '-'}}</td>
                        <td>
                            @if($caja->estado == 1)
                                <span class="badge bg-primary">Abierta</span>
                            @else
                                <span class="badge bg-secondary">Cerrada</span>
                            @endif
                        </td>

                        <td>{{$caja->total_efectivo}}</td>
                        <td>{{$caja->total_tarjeta}}</td>
                        <td>{{$caja->total_transferencia}}</td>
                        <td>{{$caja->total_esperado - $caja->total_egresos}}</td>
                        <td>{{$caja->total_contado}}</td>
                        <td>{{$caja->total_contado - ($caja->total_esperado - $caja->total_egresos)}}</td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

<!-- MODAL APERTURA -->
<div class="modal fade" id="modalApertura" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{route('cajas.abrir')}}">
            @csrf
            <input type="hidden" name="sucursal_id" id="inputSucursalApertura">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Abrir Caja</h5>
                </div>
                <div class="modal-body">
                    <label>Monto Inicial</label>
                    <input type="number" step="0.01" name="monto_inicial" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Abrir</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CIERRE -->
<div class="modal fade" id="modalCierre" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{route('cajas.cerrar')}}">
            @csrf
            <input type="hidden" name="sucursal_id" id="inputSucursalCierre">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Cerrar Caja</h5>
                </div>
                <div class="modal-body">
                    <label>Total Contado (físico en efectivo)</label>
                    <input type="number" step="0.01" name="total_contado" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2"></script>
<script src="{{ asset('js/datatables-simple-demo.js') }}"></script>
<script>
    $(document).ready(function(){

    $('#modalApertura').on('show.bs.modal', function () {
    $('#inputSucursalApertura').val($('#sucursal_id').val());
    });
    $('#modalCierre').on('show.bs.modal', function () {
    $('#inputSucursalCierre').val($('#sucursal_id').val());
    });
        let sucursalId = $('select[name="sucursal_id"]').val();

        $.get(`/cajas/activa/${sucursalId}`, function(res) {
            if (res) {
                // hay caja abierta
                $('#btnAbrirCaja').hide();
                $('#btnCerrarCaja').show();
            } else {
                $('#btnAbrirCaja').show();
                $('#btnCerrarCaja').hide();
            }
        });
    });

    function abrirCaja() {
        $.ajax({
            url: '/cajas/abrir',
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                sucursal_id: $('select[name="sucursal_id"]').val(),
                monto_inicial: $('#monto_inicial').val()
            },
            success: function(res) {
                Swal.fire('OK', res.message, 'success');
                location.reload();
            },
            error: function(err) {
                Swal.fire('Error', err.responseJSON.message, 'error');
            }
        });
    }

    function cerrarCaja() {
        $.ajax({
            url: '/cajas/cerrar',
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                sucursal_id: $('select[name="sucursal_id"]').val(),
                total_contado: $('#total_contado').val()
            },
            success: function(res) {
                Swal.fire('OK', res.message, 'success');
                location.reload();
            },
            error: function(err) {
                Swal.fire('Error', err.responseJSON.message, 'error');
            }
        });
    }
</script>
@endpush