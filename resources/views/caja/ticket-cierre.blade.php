<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cierre de Caja #{{ $caja->id }}</title>
<style>
    body {
        font-family: 'Arial', 'Helvetica', sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 20px;
        font-size: 16px;
        line-height: 1.4;
    }
    .document {
        background: #fff;
        width: 360px;
        margin: 0 auto 24px;
        padding: 20px;
        border: 1px dashed #999;
    }
    .center { text-align: center; }
    .b { font-weight: bold; }
    .document-title { font-size: 22px; font-weight: bold; text-align: center; margin: 10px 0; }
    .line { border-top: 2px dashed #000; margin: 12px 0; }
    .info-row { display: flex; justify-content: space-between; font-size: 16px; margin-bottom: 6px; }
    .info-row-lg { display: flex; justify-content: space-between; font-size: 18px; margin-bottom: 6px; font-weight: bold; }
    .total-final { font-size: 24px; font-weight: bold; display: flex; justify-content: space-between; margin-top: 10px; padding-top: 10px; border-top: 2px solid #000; }
    .diff-positive { color: #000; }
    .diff-negative { color: #000; background: #fff; border: 2px solid #000; padding: 4px 8px; }
    .section-title { font-size: 18px; font-weight: bold; margin: 12px 0 6px; }

    @media print {
        body { background: #fff; padding: 0; font-size: 15px; }
        .document { border: none; margin: 0; width: 100%; max-width: 380px; padding: 10px; }
        .no-print { display: none; }
    }
</style>
</head>
<body>

<div class="no-print center" style="margin-bottom:20px">
    <button onclick="window.print()" style="padding:12px 24px;font-size:16px;cursor:pointer;background:#0d6efd;color:#fff;border:none;border-radius:6px">
        🖨 Imprimir cierre de caja
    </button>
    <a href="{{ route('cajas.report') }}" style="margin-left:10px;font-size:15px">Volver al reporte</a>
</div>

<div class="document">
    <div class="center">
        <img src="{{ asset('storage/logo/logo-creperia.png') }}" alt="Logo" style="max-width:150px" onerror="this.style.display='none'">
    </div>
    <div class="document-title">CIERRE DE CAJA</div>
    <div class="center" style="font-size:16px">Caja #{{ $caja->id }}</div>

    <div class="line"></div>

    <div class="info-row"><span>Sucursal:</span><span class="b">{{ $caja->sucursal->sucursal ?? '-' }}</span></div>
    <div class="info-row"><span>Apertura:</span><span>{{ $caja->fecha_apertura }}</span></div>
    <div class="info-row"><span>Cierre:</span><span>{{ $caja->fecha_cierre ?? '-' }}</span></div>
    <div class="info-row"><span>Cajero apertura:</span><span>{{ $caja->usuarioApertura->name ?? '-' }}</span></div>
    <div class="info-row"><span>Cajero cierre:</span><span>{{ $caja->usuarioCierre->name ?? '-' }}</span></div>

    <div class="line"></div>
    <div class="section-title">💰 VALOR DE APERTURA</div>
    <div class="info-row-lg"><span>Monto inicial:</span><span>${{ number_format($montoInicial, 2) }}</span></div>

    <div class="line"></div>
    <div class="section-title">📊 MOVIMIENTOS DEL TURNO</div>
    <div class="info-row"><span>Efectivo:</span><span class="b">${{ number_format($caja->total_efectivo, 2) }}</span></div>
    <div class="info-row"><span>Transferencia:</span><span class="b">${{ number_format($caja->total_transferencia, 2) }}</span></div>
    <div class="info-row"><span>Tarjeta:</span><span class="b">${{ number_format($caja->total_tarjeta, 2) }}</span></div>
    <div class="info-row"><span>Egresos (gastos):</span><span class="b">-${{ number_format($totalEgresos, 2) }}</span></div>

    <div class="line"></div>
    <div class="info-row-lg"><span>TOTAL ESPERADO:</span><span>${{ number_format($totalEsperado, 2) }}</span></div>
    <div class="info-row-lg"><span>TOTAL CONTADO:</span><span>${{ number_format($caja->total_contado, 2) }}</span></div>

    <div class="line"></div>
    <div class="section-title">📌 DIFERENCIA</div>
    <div class="total-final">
        <span>{{ $diferencia < 0 ? 'FALTANTE' : ($diferencia > 0 ? 'SOBRANTE' : 'CUADRE') }}:</span>
        <span>${{ number_format(abs($diferencia), 2) }}</span>
    </div>
    @if(abs($diferencia) > 0.01)
        <div class="center" style="font-size:14px;margin-top:8px">
            {{ $diferencia < 0 ? '⚠ Faltante en caja' : '⚠ Sobrante en caja' }}
        </div>
    @else
        <div class="center" style="font-size:14px;margin-top:8px">✓ Caja cuadrada correctamente</div>
    @endif

    <div class="line"></div>
    <div class="center" style="font-size:14px">_________________________</div>
    <div class="center" style="font-size:14px">Firma responsable</div>

    <div class="line"></div>
    <div class="center" style="font-size:12px">Generado: {{ now()->format('d/m/Y H:i:s') }}</div>
</div>

</body>
</html>
