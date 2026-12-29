<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; }

        .titulo {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .nrocot {
            text-align: center;
            font-size: 20px;
            
        }

        .no-tributario {
            text-align: center;
            font-size: 12px;
            color: midnightblue;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
        }
    </style>
</head>
<body>
<table style="border-collapse: collapse">
	<tr  align="left">
		<td rowspan="3"style="width:35%;" align="left;top" class="align_top" height="50">
			<div class="align_left">
					
						<img  src="{{ public_path('storage/logos/logo.jpeg')}}" width="200"/>
					
			</div>
		</td>
		
		<td style="border-bottom: solid white 1px;" height="17"align="left"colspan="2">
			<font size=2><b><!--A1--></b></font>
		</td>
        <td style="border-bottom: solid white 1px;" >
			<font size=2><b></b></font>
		</td>
		

	</tr>
	<tr style="border-bottom: solid white 1px;border-top: solid white 1px;" align="left">
		
		
		<td colspan="2" style="width:42%;border-bottom: solid white 1px;border-top: solid white 1px;" height="25"align="left" border="0" cellspacing="0" cellpadding="5">
			<font size=2><b>
                <div class="titulo">    
                        COTIZACIÓN   
                </div>
            </b></font>
		</td>
		<td style="width:25%;border-bottom: solid white 1px;border-top: solid white 1px;" height="25"align="left" border="0" cellspacing="0" cellpadding="5" class="align-right">
			
                <div class="nrocot"> 
                    <font size=3>Nro:<b>
                        {{ $cotizacion->numero_comprobante }}
                    </b></font>
                </div>
            
		</td>

	</tr>
    <tr style="border-bottom: solid white 1px;border-top: solid white 1px;" align="left">
		
		
		<td  colspan="2" style="width:42%;border-top: solid white 1px;" height="25"align="left" border="0" cellspacing="0" cellpadding="5">
			<font size=2><b>
                <div class="no-tributario">
                    DOCUMENTO INFORMATIVO NO TRIBUTARIO
                </div></b></font>
		</td>
		<td style="width:25%;border-top: solid white 1px;" height="25"align="left" border="0" cellspacing="0" cellpadding="5"class="align_right">
			<font size=2><b></b></font>
		</td>

	</tr>
</table>




<br>

<strong>Cliente :</strong> {{ $cotizacion->cliente->persona->razon_social }}<br>
<strong>Fecha registro :</strong> {{ $cotizacion->fecha_hora }}<br>
<strong>Válido hasta&nbsp;&nbsp;&nbsp;&nbsp;:</strong> {{ \Carbon\Carbon::parse($cotizacion->validez)->format('d-m-Y')}}<br>
<br>
@php
    $subtotalGeneral = round($cotizacion->total - $cotizacion->impuesto, 2);
    $iva = $cotizacion->impuesto;
    $totalGeneral = $cotizacion->total;
@endphp
<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Lote</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cotizacion->productos as $producto)
        @php
            $lote = \App\Models\LoteProducto::find($producto->pivot->lote_producto_id);
            $pvp = (float) $producto->pivot->precio_venta;
            $precioSinIva = \App\Support\CalculoIva::precioSinIvaVisual($pvp);
            $subtotalSinIva = \App\Support\CalculoIva::subtotalLineaSinIvaVisual(
                (float) $producto->pivot->cantidad,
                $pvp,
                (float) ($producto->pivot->descuento ?? 0)
            );
        @endphp
        <tr>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $lote->codigo_lote ?? 'N/A' }}</td>
            <td>{{ $producto->pivot->cantidad }}</td>
            <td>{{ number_format($precioSinIva, 2) }}</td>
            <td>{{ number_format($subtotalSinIva, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<br><br>

<table style="width: 40%; margin-left: auto; border-collapse: collapse;">

    <tr>
        <td style="text-align:right; font-weight:bold;">
            Subtotal:
        </td>

        <td style="text-align:right;">
            {{ number_format($subtotalGeneral, 2) }}
        </td>
    </tr>

    <tr>
        <td style="text-align:right; font-weight:bold;">
            IVA:
        </td>

        <td style="text-align:right;">
            {{ number_format($iva, 2) }}
        </td>
    </tr>

    <tr>
        <td style="text-align:right; font-weight:bold;">
            Total:
        </td>

        <td style="text-align:right; font-weight:bold;">
            {{ number_format($totalGeneral, 2) }}
        </td>
    </tr>

</table>

</body>
</html>