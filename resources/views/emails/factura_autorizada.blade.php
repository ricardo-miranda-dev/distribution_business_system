<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura Electrónica Autorizada</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, Helvetica, sans-serif; color:#333;">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f4f4;">
        <tr>
            <td align="center" style="padding:20px 10px;">

                {{-- Contenedor principal --}}
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="max-width:600px; background-color:#ffffff; border-radius:6px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.05);">

                    {{-- Encabezado azul --}}
                    <tr>
                        <td style="background-color:#0d3d6e; height:6px;"></td>
                    </tr>

                    {{-- Cliente --}}
                    <tr>
                        <td align="center" style="padding:28px 20px 10px 20px;">
                            <p style="margin:0; font-size:18px; font-weight:bold; color:#0d3d6e; text-transform:uppercase; letter-spacing:0.5px;">
                                {{ $persona->razon_social ?? 'CLIENTE' }}
                            </p>
                            <p style="margin:14px 0 0 0; font-size:14px; color:#666;">
                                Has recibido una <strong style="color:#333;">FACTURA</strong> de
                            </p>
                        </td>
                    </tr>

                    {{-- Logo --}}
                    <tr>
                        <td align="center" style="padding:18px 20px 8px 20px;">
                            @if(file_exists(public_path('storage/logos/logo.jpeg')))
                                <img src="{{ $message->embed(public_path('storage/logos/logo.jpeg')) }}"
                                     alt="{{ $comprobante->sucursal->nombre_comercial ?? $comprobante->sucursal->emisor }}"
                                     width="180"
                                     style="display:block; max-width:180px; height:auto; border:0;">
                            @endif
                            <p style="margin:14px 0 0 0; font-size:22px; font-weight:bold; color:#555; text-transform:uppercase; letter-spacing:1px;">
                                {{ $comprobante->sucursal->nombre_comercial ?? $comprobante->sucursal->emisor }}
                            </p>
                        </td>
                    </tr>

                    {{-- Separador --}}
                    <tr>
                        <td style="padding:18px 30px 0 30px;">
                            <hr style="border:0; border-top:2px solid #0d3d6e; margin:0;">
                        </td>
                    </tr>

                    {{-- Bloque azul con número y fecha --}}
                    <tr>
                        <td style="padding:14px 30px 0 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#0d3d6e; border-radius:2px;">
                                <tr>
                                    <td align="center" style="padding:12px 10px; color:#ffffff; font-family: Arial, sans-serif;">
                                        <p style="margin:0; font-size:14px; font-weight:bold; letter-spacing:0.5px;">
                                            {{ $comprobante->numeroFactura() }}
                                        </p>
                                        <p style="margin:4px 0 0 0; font-size:13px;">
                                            {{ $comprobante->fecha_autorizacion?->format('Y-m-d') ?? $comprobante->created_at->format('Y-m-d') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Valor --}}
                    <tr>
                        <td align="center" style="padding:30px 20px 20px 20px;">
                            <p style="margin:0; font-size:15px; color:#666;">
                                Por el valor de:
                            </p>
                            <p style="margin:8px 0 0 0; font-size:38px; font-weight:bold; color:#333;">
                                ${{ number_format($comprobante->venta->total, 2) }}
                            </p>
                        </td>
                    </tr>

                    {{-- Separador --}}
                    <tr>
                        <td style="padding:0 30px;">
                            <hr style="border:0; border-top:1px solid #e0e0e0; margin:0;">
                        </td>
                    </tr>

                    {{-- Mensaje --}}
                    <tr>
                        <td align="center" style="padding:20px 30px;">
                            <p style="margin:0; font-size:14px; color:#666; line-height:1.5;">
                                Adjunto se encuentra el <strong>RIDE (PDF)</strong> y el <strong>XML</strong> de tu comprobante electrónico, autorizado por el SRI.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer emisor --}}
                    <tr>
                        <td style="background-color:#ececec; padding:18px 30px;">
                            <p style="margin:0; text-align:center; font-size:12px; color:#555; text-transform:uppercase; letter-spacing:0.5px; font-weight:bold;">
                                {{ $comprobante->sucursal->nombre_comercial ?? $comprobante->sucursal->emisor }}
                            </p>
                            <p style="margin:6px 0 0 0; text-align:center; font-size:11px; color:#777; text-transform:uppercase; letter-spacing:0.5px;">
                                RUC {{ $comprobante->sucursal->ruc }}
                            </p>
                            <p style="margin:6px 0 0 0; text-align:center; font-size:11px; color:#777; text-transform:uppercase; letter-spacing:0.5px;">
                                {{ $comprobante->sucursal->matriz }}
                            </p>
                        </td>
                    </tr>

                    {{-- Pie --}}
                    
                    <tr>
                        <td align="center" style="padding:18px 30px 24px 30px; border-top:1px solid #e0e0e0;">
                            <p style="margin:0; font-size:11px; color:#999; line-height:1.5;">
                                Generado en DataFact - Facturación Electrónica
                            </p>
                            <p style="margin:4px 0 0 0; font-size:11px; color:#999; line-height:1.5;">
                                <a href="https://www.datafact.com.ec" target="_blank" style="color:#0d3d6e; text-decoration:none;">
                                    https://www.datafact.com.ec
                                </a>
                            </p>
                            @if(file_exists(public_path('storage/logos/logoDataFact.jpeg')))
                                <p style="margin:12px 0 0 0;">
                                    <img src="{{ $message->embed(public_path('storage/logos/logoDataFact.jpeg')) }}"
                                        alt="DataFact"
                                        width="120"
                                        style="display:inline-block; max-width:120px; height:auto; border:0;">
                                </p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px 30px 24px 30px;">
                            <p style="margin:0; font-size:11px; color:#999; line-height:1.5;">
                                Correo generado automáticamente. Por favor no responda a este mensaje.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>