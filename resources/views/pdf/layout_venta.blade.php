<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
        }
        .gray {
            background-color: #E5E8E8;
        }
        .light {
            background-color: #F8F9F9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>
    body {
       
        font-family: Arial, sans-serif;
        font-size: 12px;
        margin-left: 10px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    .gray {
        background-color: #E5E8E8;
    }

    .text-small {
        font-size: 11px;
    }

    .no-tributario {
            text-align: center;
            font-size: 12px;
            color: midnightblue;
        }
    .factura {
        width: 100%;
        height: 50%; /* media hoja */
    }   
</style>
</head>

<body>
<div class="factura">

<!-- ================= HEADER ORIGINAL ================= -->
<table>
    <tr>
        <!-- LOGO -->
        <td rowspan="3" style="width:48%; " valign="top">
            
                <img src="{{ public_path('storage/logos/logo.jpeg')}}" width="332" style="height:95px; object-fit:contain;">
            
                <!-- <img src="{{ asset('storage/logos/logo.jpeg')}}" width="330" style="height:110px; object-fit:contain;"> -->
                <!-- <img src="{{ public_path('storage/logos/logo.jpeg') }}" width="330" style="height:110px; object-fit:contain;"> -->
        </td>

        <td style="width:2%;"></td>

        <td class="gray" colspan="2"></td>
    </tr>

    <tr>
        <td></td>

        <!-- TIPO DOCUMENTO -->
        <td style="width:25%;">
            <b>{{ strtoupper($venta->comprobante->tipo_comprobante) }}</b>
        </td>
        

        <!-- NUMERO -->
        <td style="width:25%; text-align:right;">
            <b>{{ str_pad($venta->numero_comprobante, 9, '0', STR_PAD_LEFT) }}</b>
        </td>
    </tr>
    <!-- <tr>
        <td colspan="2">
            @if($tipo != 'Factura')
               
                    DOCUMENTO INFORMATIVO NO TRIBUTARIO
                
            @endif
        </td>
    </tr> -->

    <tr>
        <td  style="padding:3px; line-height:1.2;"></td>

        <!-- BLOQUE DERECHO -->
        <td class="gray" colspan="2" rowspan="2" style="padding:3px; line-height:1.1;">
            <b>Numero de Autorización:</b><br>
            {{ $venta->clave_acceso ?? 'N/D' }}<br>
            
            <b>Fecha y hora:</b><br>
            {{ $venta->fecha_hora->format('d/m/Y H:i') }} <b> Emisión:</b> NORMAL<br>

            
            
            <b>Clave de acceso:</b>
            {{ $venta->clave_acceso ?? 'N/D' }}            
        </td>
    </tr>

    <tr>
        <!-- EMISOR -->
        <td class="gray" style="padding:3px; line-height:1.2;" rowspan="2" valign="top">

            <b>Emisor:</b> {{ $venta->sucursal->emisor ?? 'N/D' }}<br>

            <b>RUC:</b> {{ $venta->sucursal->ruc ?? 'N/D' }}<br>

            <b>Establecimiento:</b> {{ $venta->sucursal->matriz ?? 'N/D' }}<br>

            <b>Correo:</b> {{ $venta->sucursal->correo ?? 'N/D' }}<br>

            <b>Teléfono:</b> {{ $venta->sucursal->telefono ?? 'N/D' }}<br>

            <!-- <b>Obligado a llevar contabilidad:</b>
            {{ $venta->sucursal->lleva_cont ? 'SI' : 'NO' }} -->

        </td>

        <td></td>
    </tr>

    <tr>
        <td></td>
        <td style="height:7px;" class="gray" colspan="2"></td>
    </tr>
</table>

<!-- ================= ESPACIO ================= -->
<table>
    <tr>
        <td class="gray" style="width:48%;height:10px;"></td>
        <td style="width:2%;height:10px;"></td>
        <td style="width:50%; height:10px;"></td>
    </tr>
</table>

<!-- ================= CLIENTE ================= -->
<table>
    <tr>
        <td class="gray" style="width:65%; padding:5px;">

            <b>Razón Social:</b> {{ $venta->cliente->persona->razon_social }}<br>
            <b>Dirección:</b> {{ $venta->cliente->persona->direccion }}<br>
            <b>Fecha Emisión:</b> {{ $venta->fecha_hora->format('d/m/Y') }}

        </td>

        <td class="gray" style="width:35%; padding:5px;">

            <b>RUC/CI:</b> {{ $venta->cliente->persona->numero_documento }}<br>
            <b>Teléfono:</b> {{ $venta->cliente->persona->telefono ?? '' }}<br>
            <b>Correo:</b> {{ $venta->cliente->persona->correo ?? '' }}

        </td>
    </tr>
</table>

<br>

<br>

<!-- ================= DETALLE ================= -->
<!-- <table>
    <thead>
        <tr class="gray">
            <th class="text-left">Producto&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th class="text-left">Lote&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
            <th class="text-center">Cantidad</th>
            <th class="text-right">P. Unit</th>
            <th class="text-right">Descuento</th>
            <th class="text-right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($venta->productos as $index => $p)
        @php
            $lote = \App\Models\LoteProducto::find($p->pivot->lote_producto_id);
        @endphp
        <tr class="{{ $index % 2 == 0 ? 'light' : 'gray' }}">
            <td>{{ $p->nombre }}</td>
            <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
            <td class="text-center">{{ $p->pivot->cantidad }}</td>
            <td class="text-right">$ {{ number_format($p->pivot->precio_venta, 2) }}</td>
            <td class="text-right">$ {{ number_format($p->pivot->descuento ?? 0, 2) }}</td>
            <td class="text-right">
                $ {{ number_format(($p->pivot->cantidad * $p->pivot->precio_venta) - ($p->pivot->descuento ?? 0), 2) }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table> -->
@php
    $items = $venta->productos;
@endphp

<!-- ================= DETALLE ================= -->

{{-- ================= PRIMER BLOQUE (4 ITEMS) ================= --}}
<table>
    <thead>
        <tr class="gray">
            <th>Producto</th>
            <th>Lote</th>
            <th class="text-center">Cantidad</th>
            <th class="text-right">P. Unit</th>
            <th class="text-right">Descuento</th>
            <th class="text-right">Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($items->take(4) as $index => $p)
            @php
                $lote = \App\Models\LoteProducto::find($p->pivot->lote_producto_id);
                $pvp = (float) $p->pivot->precio_venta;
                $precioSinIva = \App\Support\CalculoIva::precioSinIvaVisual($pvp);
                $subtotalSinIva = \App\Support\CalculoIva::subtotalLineaSinIvaVisual(
                    (float) $p->pivot->cantidad,
                    $pvp,
                    (float) ($p->pivot->descuento ?? 0)
                );
            @endphp
            <tr class="{{ $index % 2 == 0 ? 'light' : 'gray' }}">
                <td>{{ $p->nombre }}</td>
                <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
                <td class="text-center">{{ $p->pivot->cantidad }}</td>
                <td class="text-right">$ {{ number_format($precioSinIva, 2) }}</td>
                <td class="text-right">$ {{ number_format($p->pivot->descuento ?? 0, 2) }}</td>
                <td class="text-right">$ {{ number_format($subtotalSinIva, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- SALTO DE MEDIA HOJA --}}
@if($items->count() > 4)
    <div style="page-break-before: always;"></div>
@endif
@php
    $resto = $items->slice(4)->values();
@endphp

@foreach($resto->chunk(17) as $chunk)

    <table>
        <thead>
            <tr class="gray">
                <th>Producto</th>
                <th>Lote</th>
                <th class="text-center">Cantidad</th>
                <th class="text-right">P. Unit</th>
                <th class="text-right">Descuento</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($chunk as $index => $p)
                @php
                    $lote = \App\Models\LoteProducto::find($p->pivot->lote_producto_id);
                    $pvp = (float) $p->pivot->precio_venta;
                    $precioSinIva = \App\Support\CalculoIva::precioSinIvaVisual($pvp);
                    $subtotalSinIva = \App\Support\CalculoIva::subtotalLineaSinIvaVisual(
                        (float) $p->pivot->cantidad,
                        $pvp,
                        (float) ($p->pivot->descuento ?? 0)
                    );
                @endphp
                <tr class="{{ $index % 2 == 0 ? 'light' : 'gray' }}">
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
                    <td class="text-center">{{ $p->pivot->cantidad }}</td>
                    <td class="text-right">$ {{ number_format($precioSinIva, 2) }}</td>
                    <td class="text-right">$ {{ number_format($p->pivot->descuento ?? 0, 2) }}</td>
                    <td class="text-right">$ {{ number_format($subtotalSinIva, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- SALTO ENTRE HOJAS --}}
    @if(!$loop->last)
        <div style="page-break-before: always;"></div>
    @endif

@endforeach
<br>

<!-- ================= TOTALES ================= -->
<table>
    <tr>
        <td style="width: 70%;"></td>
        <td style="width: 30%;">
            <table>
                <tr class="gray">
                    <td>Subtotal</td>
                    <td class="text-right">$ {{ number_format($venta->total - $venta->impuesto, 2) }}</td>
                </tr>
                <tr class="gray">
                    <td>IVA</td>
                    <td class="text-right">$ {{ number_format($venta->impuesto, 2) }}</td>
                </tr>
                <tr class="gray">
                    <td><strong>Total</strong></td>
                    <td class="text-right"><strong>$ {{ number_format($venta->total, 2) }}</strong></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<br>

<!-- ================= FOOTER ================= -->
<table>
    <tr>
        <td class="gray">
            <strong>Información adicional</strong><br>
            Forma de Pago: 
                @if($venta->forma_pago==3)
                    TARJETA
                @elseif($venta->forma_pago==2)
                    TRANSFERENCIA
                @else
                    EFECTIVO
                @endif
            
        </td>
    </tr>
</table>
</div>
</body>
</html>