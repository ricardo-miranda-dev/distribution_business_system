@extends('template')

@section('title','Plan de cuentas')

@push('css')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css">

@endpush

@section('content')

@if(session('success'))

<script>

let message="{{session('success')}}";

const Toast=Swal.mixin({

toast:true,
position:'top-end',
showConfirmButton:false,
timer:3000

});

Toast.fire({

icon:'success',
title:message

});

</script>

@endif

<div class="container-fluid px-4">

<h1 class="mt-4">

Plan de Cuentas

</h1>

<ol class="breadcrumb mb-4">

<li class="breadcrumb-item">

<a href="{{route('panel')}}">Inicio</a>

</li>

<li class="breadcrumb-item active">

Plan de cuentas

</li>

</ol>

<div class="mb-4">

<a href="#">

<button class="btn btn-primary">

Nueva Cuenta

</button>

</a>

</div>

<div class="card">

<div class="card-header">

<i class="fas fa-sitemap me-1"></i>

Plan de cuentas

</div>

<div class="card-body">

<table
id="datatablesSimple"
class="table table-striped">

<thead>

<tr>

<th>Código</th>

<th>Cuenta</th>

<th>Tipo</th>

<th>Nivel</th>

<th>Movimiento</th>

<th>Estado</th>

<th>Acción</th>

</tr>

</thead>

<tbody>

@foreach($accounts as $account)

<tr>

<td>

{{$account->code}}

</td>

<td>

@for($i=1;$i<$account->level;$i++)

&nbsp;&nbsp;&nbsp;&nbsp;

@endfor

@if($account->level>1)

<i class="fa-solid fa-arrow-turn-up"></i>

@endif

{{$account->name}}

</td>

<td>

{{$account->accountType->name}}

</td>

<td>

{{$account->level}}

</td>

<td>

@if($account->allows_entries)

<span class="badge bg-success">

Sí

</span>

@else

<span class="badge bg-secondary">

No

</span>

@endif

</td>

<td>

@if($account->status)

<span class="badge bg-primary">

Activo

</span>

@else

<span class="badge bg-danger">

Inactivo

</span>

@endif

</td>

<td>

<div class="btn-group">

<button
class="btn btn-info btn-sm">

Editar

</button>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@endsection

@push('js')

<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2"></script>

<script src="{{asset('js/datatables-simple-demo.js')}}"></script>

@endpush