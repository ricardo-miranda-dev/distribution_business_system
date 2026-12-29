<?php

namespace App\Services\Sri;

use App\Models\ComprobanteElectronico as C;
use Carbon\Carbon;
use RuntimeException;

/**
 * Paso 3: envia el XML firmado al SRI (recepcion) y consulta su autorizacion.
 * Es idempotente: reenviar una clave ya registrada (error 43) deja el comprobante en "recibido".
 */
class EnviadorComprobante
{
    private const MAX_BYTES = 320 * 1024; // limite del envio individual segun la ficha

    public function __construct(private SriClient $sri)
    {
    }

    public static function make(): self
    {
        return new self(SriClient::desdeConfig());
    }

    public function enviar(C $c): C
    {
        if (!in_array($c->estado, [C::ESTADO_FIRMADO, C::ESTADO_PENDIENTE], true) || !$c->xml_firmado) {
            throw new RuntimeException("Solo se puede enviar un comprobante firmado (estado actual: {$c->estado})");
        }
        if (strlen($c->xml_firmado) > self::MAX_BYTES) {
            throw new RuntimeException('El XML supera los 320 KB permitidos por el SRI');
        }

        $c->intentos = $c->intentos + 1;
        $c->ultimo_intento_at = now();

        try {
            $r = $this->sri->recepcion($c->ambiente, $c->xml_firmado);
        } catch (\Throwable $e) {
            // Sin respuesta no sabemos si el SRI lo recibio: queda pendiente y el reenvio es seguro (error 43)
            $this->registrar($c, 'errores_red', ['fecha' => now()->toIso8601String(), 'etapa' => 'recepcion', 'error' => $e->getMessage()]);
            $c->estado = C::ESTADO_PENDIENTE;
            $c->save();

            throw new RuntimeException('No se pudo contactar al SRI (recepcion): ' . $e->getMessage(), 0, $e);
        }

        $this->registrar($c, 'recepcion', ['fecha' => now()->toIso8601String()] + $r);
        $c->estado = EstadosSri::desdeRecepcion($r);
        $c->save();

        return $c;
    }

    public function consultar(C $c): C
    {
        if (!in_array($c->estado, [C::ESTADO_RECIBIDO, C::ESTADO_PENDIENTE], true)) {
            throw new RuntimeException("Solo se consulta la autorizacion de un comprobante recibido (estado actual: {$c->estado})");
        }

        try {
            $a = $this->sri->autorizacion($c->ambiente, $c->clave_acceso);
        } catch (\Throwable $e) {
            $this->registrar($c, 'errores_red', ['fecha' => now()->toIso8601String(), 'etapa' => 'autorizacion', 'error' => $e->getMessage()]);
            $c->save();

            throw new RuntimeException('No se pudo contactar al SRI (autorizacion): ' . $e->getMessage(), 0, $e);
        }

        $c->ultimo_intento_at = now();
        $nuevo = EstadosSri::desdeAutorizacion($a);

        if ($nuevo === C::ESTADO_AUTORIZADO) {
            $c->numero_autorizacion = $a['numeroAutorizacion'] ?: $c->clave_acceso;
            $c->fecha_autorizacion = $a['fechaAutorizacion'] ? Carbon::parse($a['fechaAutorizacion']) : now();
            $c->xml_autorizado = $this->xmlAutorizado($a, $c);
        }

        // El XML completo no se guarda en el historial de mensajes
        $resumen = ['fecha' => now()->toIso8601String()] + array_diff_key($a, ['comprobante' => 1]);
        $this->registrar($c, 'autorizacion', $resumen);

        if ($nuevo !== null) {
            $c->estado = $nuevo;
        }
        $c->save();

        return $c;
    }

    /** Envoltorio <autorizacion> con el comprobante, el formato que se entrega al cliente. */
    private function xmlAutorizado(array $a, C $c): string
    {
        $comprobante = $a['comprobante'] !== '' ? $a['comprobante'] : $c->xml_firmado;
        $comprobante = str_replace(']]>', ']]]]><![CDATA[>', $comprobante);
        $h = fn (string $v) => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<autorizacion>'
            . '<estado>AUTORIZADO</estado>'
            . '<numeroAutorizacion>' . $h($c->numero_autorizacion) . '</numeroAutorizacion>'
            . '<fechaAutorizacion>' . $h($a['fechaAutorizacion'] ?: $c->fecha_autorizacion->toIso8601String()) . '</fechaAutorizacion>'
            . '<ambiente>' . $h($a['ambiente'] ?: ($c->ambiente === 1 ? 'PRUEBAS' : 'PRODUCCION')) . '</ambiente>'
            . '<comprobante><![CDATA[' . $comprobante . ']]></comprobante>'
            . '</autorizacion>';
    }

    /** Guarda el historial de respuestas (maximo las ultimas 10 de cada tipo). */
    private function registrar(C $c, string $clave, array $dato): void
    {
        $m = $c->mensajes ?? [];
        $historial = $m[$clave] ?? [];
        $historial[] = $dato;
        $m[$clave] = array_slice($historial, -10);
        $c->mensajes = $m;
    }
}