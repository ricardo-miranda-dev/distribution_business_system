<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>RIDE {{ $venta->comprobanteElectronico->numeroFactura() }}</title>
    <style>
        @page { margin: 20px 25px; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
        }
        table { width: 100%; border-collapse: collapse; }
        .b { font-weight: bold; }
        .c { text-align: center; }
        .r { text-align: right; }
        .gray { background-color: #ECECEC; }
        .border { border: 1px solid #333; }
        .border-top { border-top: 1px solid #333; }
        .border-bottom { border-bottom: 1px solid #333; }
        .pad-3 { padding: 3px; }
        .pad-5 { padding: 5px; }
        .lh-12 { line-height: 1.2; }
        .valign-top { vertical-align: top; }
        .valign-mid { vertical-align: middle; }
        .w-48 { width: 48%; }
        .w-50 { width: 50%; }
        .w-33 { width: 33%; }
        .w-25 { width: 25%; }
        .w-20 { width: 20%; }
        .w-15 { width: 15%; }
        .w-10 { width: 10%; }
        .w-5  { width: 5%; }
        .small { font-size: 8px; }
        .title { font-size: 13px; }
        .subtitle { font-size: 10px; }
        .mt-8 { margin-top: 8px; }
        .logo { max-height: 90px; object-fit: contain; }
    </style>
</head>
<body>

@php
    use App\Support\CalculoIva;
    use App\Models\LoteProducto;

    $ce       = $venta->comprobanteElectronico;
    $sucursal = $venta->sucursal;
    $persona  = $venta->cliente?->Persona;

    // Total autorizado por el SRI (del XML firmado): fuente autoritativa.
    $gen      = $ce?->mensajes['generacion'] ?? [];
    $totalAut = (float) ($gen['importe_total'] ?? $venta->total);
    $ivaAut   = (float) ($gen['iva'] ?? $venta->impuesto);
    $baseAut  = round($totalAut - $ivaAut, 2);

    $ambiente = ((int) $ce?->ambiente === 2) ? 'PRODUCCIÓN' : 'PRUEBAS';

    $descuentoTotal = $venta->productos->sum(fn ($p) => (float) ($p->pivot->descuento ?? 0));
@endphp

{{-- ============================================================
     ENCABEZADO
     ============================================================ --}}
<table>
    <tr>
        <td rowspan="4" class="w-48 valign-top" style="padding-right:8px;">
            @if(file_exists(public_path('storage/logos/logo.jpeg')))
                <img src="{{ public_path('storage/logos/logo.jpeg') }}" class="logo" width="300">
            @endif
        </td>
        <td class="w-5"></td>
        <td colspan="2" class="c border valign-mid pad-3">
            <div class="title b">R.U.C. {{ $sucursal->ruc }}</div>
            <div class="subtitle b">FACTURA</div>
        </td>
    </tr>
    <tr>
        <td></td>
        <td colspan="2" class="c border pad-3">
            <span class="b">No. {{ $ce?->numeroFactura() ?? 'N/D' }}</span>
        </td>
    </tr>
    <tr>
        <td></td>
        <td colspan="2" class="border pad-3 lh-12">
            <div class="b">NÚMERO DE AUTORIZACIÓN:</div>
            <div style="word-break:break-all;">{{ $ce?->numero_autorizacion ?? 'N/D' }}</div>
        </td>
    </tr>
    <tr>
        <td></td>
        <td colspan="2" class="border pad-3 lh-12">
            <div>
                <span class="b">FECHA Y HORA DE AUTORIZACIÓN:</span>
                {{ $ce?->fecha_autorizacion?->format('d/m/Y H:i:s') ?? 'N/D' }}
            </div>
            <div><span class="b">AMBIENTE:</span> {{ $ambiente }}</div>
            <div><span class="b">EMISIÓN:</span> NORMAL</div>
            <div style="word-break:break-all;">
                <span class="b">CLAVE DE ACCESO:</span><br>
                {{ $ce?->clave_acceso ?? 'N/D' }}
            </div>
        </td>
    </tr>
    <tr>
        <td class="border pad-3 lh-12 valign-top">
            <div class="subtitle b">EMISOR</div>
            <div><span class="b">RAZÓN SOCIAL:</span> {{ $sucursal->emisor ?? 'N/D' }}</div>
            <div><span class="b">NOMBRE COMERCIAL:</span> {{ $sucursal->nombre_comercial ?? 'N/D' }}</div>
            <div><span class="b">DIRECCIÓN MATRIZ:</span> {{ $sucursal->matriz ?? 'N/D' }}</div>
            <div><span class="b">DIRECCIÓN SUCURSAL:</span> {{ $sucursal->direccion_establecimiento ?? 'N/D' }}</div>
            <div>
                <span class="b">OBLIGADO A LLEVAR CONTABILIDAD:</span>
                {{ strtoupper($sucursal->lleva_cont ?? 'NO') }}
            </div>
            @if(!empty($sucursal->contribuyente_especial))
                <div><span class="b">CONTRIBUYENTE ESPECIAL:</span> {{ $sucursal->contribuyente_especial }}</div>
            @endif
            @if(!empty($sucursal->regimen))
                <div><span class="b">RÉGIMEN:</span> {{ $sucursal->regimen }}</div>
            @endif
        </td>
        <td></td>
        <td colspan="2" class="border pad-3 lh-12 valign-top">
            <div class="subtitle b">ADQUIRIENTE</div>
            <div><span class="b">RAZÓN SOCIAL:</span> {{ $persona->razon_social ?? 'CONSUMIDOR FINAL' }}</div>
            <div><span class="b">IDENTIFICACIÓN:</span> {{ $persona->numero_documento ?? '9999999999999' }}</div>
            <div><span class="b">FECHA EMISIÓN:</span> {{ $venta->fecha_hora->format('d/m/Y') }}</div>
            <div><span class="b">DIRECCIÓN:</span> {{ $persona->direccion ?? 'S/N' }}</div>
            <div><span class="b">CORREO:</span> {{ $persona->correo ?? '' }}</div>
            <div><span class="b">TELÉFONO:</span> {{ $persona->telefono ?? '' }}</div>
        </td>
    </tr>
</table>

{{-- ============================================================
     DETALLE
     ============================================================ --}}
<table class="mt-8">
    <thead>
        <tr class="gray border">
            <th class="border c pad-3 w-10">Código</th>
            <th class="border c pad-3 w-5">Cant.</th>
            <th class="border c pad-3">Descripción</th>
            <th class="border c pad-3 w-15">P. Unitario</th>
            <th class="border c pad-3 w-10">Desc.</th>
            <th class="border c pad-3 w-15">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($venta->productos as $p)
            @php
                $cant = (float) $p->pivot->cantidad;
                $pvp  = (float) $p->pivot->precio_venta;
                $desc = (float) ($p->pivot->descuento ?? 0);

                $precioSinIva   = CalculoIva::precioSinIvaVisual($pvp);
                $subtotalSinIva = CalculoIva::subtotalLineaSinIvaVisual($cant, $pvp, $desc);

                $lote = $p->pivot->lote_producto_id
                    ? LoteProducto::find($p->pivot->lote_producto_id)
                    : null;
            @endphp
            <tr>
                <td class="border c pad-3">{{ $p->codigo ?? $p->id }}</td>
                <td class="border c pad-3">{{ number_format($cant, 2) }}</td>
                <td class="border pad-3">
                    {{ $p->nombre }}
                    @if($lote?->codigo_lote)
                        <span class="small"> (Lote: {{ $lote->codigo_lote }})</span>
                    @endif
                </td>
                <td class="border r pad-3">$ {{ number_format($precioSinIva, 2) }}</td>
                <td class="border r pad-3">$ {{ number_format($desc, 2) }}</td>
                <td class="border r pad-3">$ {{ number_format($subtotalSinIva, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- ============================================================
     TOTALES + INFORMACIÓN ADICIONAL
     ============================================================ --}}
<table class="mt-8">
    <tr class="valign-top">
        <td class="w-50 border pad-5 lh-12" style="padding-right:10px;">
            <div class="subtitle b">INFORMACIÓN ADICIONAL</div>
            <div>
                <span class="b">Forma de pago:</span>
                @switch((int) $venta->forma_pago)
                    @case(2) TRANSFERENCIA @break
                    @case(3) TARJETA @break
                    @default EFECTIVO
                @endswitch
            </div>
            @if($persona?->correo)
                <div><span class="b">Email:</span> {{ $persona->correo }}</div>
            @endif
            @if($persona?->telefono)
                <div><span class="b">Teléfono:</span> {{ $persona->telefono }}</div>
            @endif
        </td>

        <td class="w-50">
            <table class="border">
                <tr>
                    <td class="pad-3 border-bottom">SUBTOTAL 15%</td>
                    <td class="pad-3 border-bottom r">$ {{ number_format($baseAut, 2) }}</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">SUBTOTAL 0%</td>
                    <td class="pad-3 border-bottom r">$ 0.00</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">SUBTOTAL NO OBJETO</td>
                    <td class="pad-3 border-bottom r">$ 0.00</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">SUBTOTAL EXENTO</td>
                    <td class="pad-3 border-bottom r">$ 0.00</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">SUBTOTAL</td>
                    <td class="pad-3 border-bottom r">$ {{ number_format($baseAut, 2) }}</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">DESCUENTO</td>
                    <td class="pad-3 border-bottom r">$ {{ number_format($descuentoTotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="pad-3 border-bottom">IVA 15%</td>
                    <td class="pad-3 border-bottom r">$ {{ number_format($ivaAut, 2) }}</td>
                </tr>
                <tr class="gray">
                    <td class="pad-3 b">VALOR TOTAL</td>
                    <td class="pad-3 b r">$ {{ number_format($totalAut, 2) }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>