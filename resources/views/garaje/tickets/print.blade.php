<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ticket {{ $ticket->codigo_barras }}</title>
<style>
@page { size: 80mm auto; margin: 2mm; }
body { font-family: 'Courier New', monospace; font-size: 12px; width: 76mm; }
.center { text-align: center; }
.row { display: flex; justify-content: space-between; }
hr { border: none; border-top: 1px dashed #000; margin: 6px 0; }
.barcode svg { width: 100%; height: 50px; }
</style>
</head>
<body onload="window.print();">
  <div class="center">
    <strong>PARQUEADERO</strong><br>
    <small>Ticket de Ingreso</small>
  </div>
  <hr>
  <div class="row"><span>Ticket:</span><span>{{ $ticket->codigo_barras }}</span></div>
  <div class="row"><span>Placa:</span><span>{{ $ticket->placa }}</span></div>
  <div class="row"><span>Tipo:</span><span>{{ $ticket->tipoVehiculo->nombre }}</span></div>
  @if($ticket->cubiculo)
  <div class="row"><span>Cubículo:</span><span>{{ $ticket->cubiculo->codigo }}</span></div>
  @endif
  <div class="row"><span>Ingreso:</span><span>{{ $ticket->fecha_hora_ingreso->format('d/m/Y H:i') }}</span></div>
  <hr>
  <div class="center barcode">
    {!! DNS1D::getBarcodeHTML($ticket->codigo_barras, 'C128', 1.5, 40) !!}
  </div>
  <hr>
  <div class="center">
    Tarifa: ${{ number_format($ticket->tarifa_aplicada, 2) }}/hora<br>
    Hora o fracción. Conserve su ticket.
  </div>
</body>
</html>