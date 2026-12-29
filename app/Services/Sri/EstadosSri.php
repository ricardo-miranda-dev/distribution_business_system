<?php

namespace App\Services\Sri;

use App\Models\ComprobanteElectronico as C;

/**
 * Traduce las respuestas del SRI a los estados del comprobante en el ERP.
 * Reglas tomadas de la ficha tecnica (seccion 5, tabla de errores y seccion 7).
 */
class EstadosSri
{
    /** Respuesta de recepcion -> estado local (recibido | rechazado | pendiente). */
    public static function desdeRecepcion(array $r): string
    {
        if ($r['estado'] === 'RECIBIDA') {
            return C::ESTADO_RECIBIDO;
        }

        if ($r['estado'] === 'DEVUELTA') {
            // 43 = clave de acceso ya registrada: el SRI ya lo tiene, solo falta consultar la autorizacion
            foreach ($r['mensajes'] as $m) {
                if ($m['identificador'] === '43') {
                    return C::ESTADO_RECIBIDO;
                }
            }

            return C::ESTADO_RECHAZADO;
        }

        return C::ESTADO_PENDIENTE;
    }

    /** Respuesta de autorizacion -> estado local, o null si sigue en procesamiento. */
    public static function desdeAutorizacion(array $a): ?string
    {
        if (!$a['encontrado']) {
            return null;
        }

        // 70 = clave de acceso en procesamiento: no reenviar, seguir consultando
        foreach ($a['mensajes'] as $m) {
            if ($m['identificador'] === '70') {
                return null;
            }
        }

        return match ($a['estado']) {
            'AUTORIZADO'                  => C::ESTADO_AUTORIZADO,
            'RECHAZADO', 'NO AUTORIZADO'  => C::ESTADO_RECHAZADO,
            default                       => null, // EN PROCESO u otro estado desconocido
        };
    }
}