<h2>Factura Electrónica Autorizada</h2>

<p>Estimado/a {{ $persona->razon_social ?? 'Cliente' }},</p>

<p>Su factura ha sido autorizada por el Servicio de Rentas Internas (SRI).</p>

<table cellpadding="6" style="border-collapse: collapse;">
    <tr>
        <td><strong>Número:</strong></td>
        <td>{{ $comprobante->numeroFactura() }}</td>
    </tr>
    <tr>
        <td><strong>Clave de Acceso:</strong></td>
        <td>{{ $comprobante->clave_acceso }}</td>
    </tr>
    <tr>
        <td><strong>N.º Autorización:</strong></td>
        <td>{{ $comprobante->numero_autorizacion }}</td>
    </tr>
    <tr>
        <td><strong>Fecha Autorización:</strong></td>
        <td>{{ $comprobante->fecha_autorizacion?->format('d/m/Y H:i:s') }}</td>
    </tr>
</table>

<p>Adjunto encontrará el RIDE (representación impresa) y el archivo XML autorizado.</p>

<p>Saludos cordiales.</p>