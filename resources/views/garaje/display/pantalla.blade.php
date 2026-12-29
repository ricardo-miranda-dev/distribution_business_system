<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="refresh" content="10">
<title>Parqueadero - Disponibilidad</title>
<style>
body { background:#0d1117; color:#fff; font-family:Arial,sans-serif; margin:0; height:100vh; display:flex; flex-direction:column; justify-content:center; align-items:center; }
h1 { font-size:3rem; letter-spacing:6px; margin:0 0 1rem 0; opacity:.85; }
.cifra { font-size:16rem; font-weight:bold; line-height:1; }
.verde { color:#2ecc71; } .amarillo { color:#f1c40f; } .rojo { color:#e74c3c; }
.pie { font-size:1.6rem; opacity:.75; margin-top:1rem; }
.pct { font-size:2rem; margin-top:1rem; opacity:.9; }
</style>
</head>
<body>
<h1>PARQUEADERO</h1>
@php
    $pct = $total > 0 ? round((($total - $libres) / $total) * 100, 1) : 0;
    $clase = $pct >= 80 ? 'rojo' : ($pct >= 50 ? 'amarillo' : 'verde');
@endphp
<div class="cifra {{ $clase }}">{{ $libres }}</div>
<div class="pie">ESPACIOS DISPONIBLES</div>
<div class="pct">Ocupación: {{ $pct }}% ({{ $total - $libres }}/{{ $total }})</div>
<div class="pie" style="font-size:1.1rem; opacity:.5;">{{ now()->format('d/m/Y H:i:s') }}</div>
</body>
</html>