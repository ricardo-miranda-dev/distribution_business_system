<style>
    body {
        width: 55mm;
        font-size: 9px;
        font-family: monospace;
    }
    @media print {
        body {
            width: 55mm;
            font-family: monospace;
        }
    }
    @page {
            margin: 2;
        }

    body {
        margin: 2;
        padding: 0;
    }
    .center {
        text-align: center;
    }

    .left {
        text-align: left;
    }

    .right {
        text-align: right;
    }

    .line {
        display: flex;
        justify-content: space-between;
    }

    .separator {
        border-top: 1px dashed #000;
        margin: 4px 0;
    }

    .bold {
        font-weight: bold;
    }
    .col-cant { width: 10%; }
    .col-desc { width: 40%; }
    .col-precio { width: 20%; text-align: right; }
    .col-subt { width: 30%; text-align: right; }
</style>

<div>

    <!-- ENCABEZADO -->
    <div class="center bold">
        {{ $venta->sucursal->matriz }}
    </div>

    <div class="">
        EMISOR: {{ $venta->sucursal->emisor ?? 'XXXXXXXXXXXX' }}<br>
        {{ $venta->sucursal->direccion ?? '' }}
    </div>

    <div class="">
        RUC: {{ $venta->sucursal->ruc ?? 'XXXXXXXXXXXX' }}<br>
        {{ $venta->sucursal->direccion ?? '' }}
    </div>

    <div class="separator"></div>
    
    <!-- INFO FACTURA -->
    <div>Factura #: {{ $venta->numero_comprobante ?? '000-000-000000' }}</div>
    <div>Fecha: {{ $venta->created_at }}</div>
    <div>Hora: {{ $venta->created_at->format('H:i:s') }}</div>
    @php
        $clave = $venta->clave_acceso ?? '';
        $parte1 = substr($clave, 0, 38);
        $parte2 = substr($clave, 38);
    @endphp

    <div>Clave de Acceso:</div>
    <div>{{ $parte1 }}</div>
    <div>{{ $parte2 }}</div>
    <div>DOCUMENTO SIN VALIDEZ TRIBUTARIA</div>
    <div class="separator"></div>

    <!-- CLIENTE -->
    <div>Cliente: {{ $venta->cliente->persona->razon_social ?? 'CONSUMIDOR FINAL' }}</div>
    <div>RUC/CI: {{ $venta->cliente->persona->numero_documento ?? '-' }}</div>
    <div>Dirección: {{ $venta->cliente->persona->direccion ?? '-' }}</div>
    <div>Teléfono: {{ $venta->cliente->persona->telefono ?? '-' }}</div>

    <div class="separator"></div>

    <table style="width:100%; table-layout: fixed; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="width:10%; text-align:left;">QTY&nbsp;</th>
                <th style="width:45%; text-align:left;">Desc</th>
                <th style="width:20%; text-align:right;">Prec</th>
                <th style="width:25%; text-align:right;">Subt</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->productos as $item)
                @php
                    $pvp = (float) $item->pivot->precio_venta;
                    $precioSinIva = \App\Support\CalculoIva::precioSinIvaVisual($pvp);
                    $subtotalSinIva = \App\Support\CalculoIva::subtotalLineaSinIvaVisual(
                        (float) $item->pivot->cantidad,
                        $pvp,
                        (float) ($item->pivot->descuento ?? 0)
                    );
                @endphp
                <tr>
                    <td style="width:10%; text-align:center;">{{ $item->pivot->cantidad }}</td>
                    <td>{{ Str::limit($item->nombre, 12) }}</td>
                    <td style="text-align:right;">
                        {{ number_format($precioSinIva, 2) }}
                    </td>
                    <td style="text-align:right;">
                        {{ number_format($subtotalSinIva, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="separator"></div>

    <!-- FORMA DE PAGO -->
    <div>F-Pago: 
        @if($venta->forma_pago==3)
            TARJETA
        @elseif($venta->forma_pago==2)
            TRANSFERENCIA
        @else
            EFECTIVO
        @endif
    </div>

    <div class="separator"></div>

    <!-- TOTALES -->
    <table style="width:100%; table-layout: fixed;">
        <tr>
            <td style="width:70%;">Subtotal 0%</td>
            <td style="width:30%; text-align:right;">
                {{ number_format($venta->subtotal_0 ?? 0, 2) }}
            </td>
        </tr>

        <tr>
            <td>Subtotal 15%</td>
            <td style="text-align:right;">
                {{ number_format(($venta->total - $venta->impuesto), 2) }}
            </td>
        </tr>

        <tr>
            <td>IVA 15%</td>
            <td style="text-align:right;">
                {{ number_format($venta->impuesto, 2) }}
            </td>
        </tr>

        <tr>
            <td class="bold">Total Venta</td>
            <td class="bold" style="text-align:right;">
                {{ number_format($venta->total, 2) }}
            </td>
        </tr>
    </table>
    <div class="separator"></div>

    <!-- FIRMAS -->
    <br><br>
    <div>________________________</div>
    <div>RECIBIDO POR:</div>

    <br><br>

    <div>________________________</div>
    <div>ENTREGADO POR: {{ auth()->user()->name ?? '' }}</div>

    <div class="separator"></div>

    <!-- FOOTER -->
    <div class="center">
        <br>
        DATAFACT - FACTURACIÓN ELECTRÓNICA
    </div>
    <center>
        <br>
        ¡Gracias por su compra!
    </center>
</div>