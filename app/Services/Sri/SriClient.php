<?php

namespace App\Services\Sri;

use SoapClient;

/**
 * Cliente SOAP de los web services de recepcion y autorizacion del SRI.
 * Devuelve arreglos normalizados (nunca objetos SOAP).
 */
class SriClient
{
    /** @var array<string, SoapClient> */
    private array $clientes = [];

    public function __construct(
        private array $wsdl,
        private int $timeout = 30,
        private ?string $ciphers = null,
    ) {
    }

    public static function desdeConfig(): self
    {
        return new self(config('sri.wsdl'), (int) config('sri.timeout'), config('sri.ssl_ciphers'));
    }

    /**
     * Recepcion. $xmlFirmado se pasa tal cual: SoapClient lo codifica en base64
     * porque el parametro "xml" del WSDL es de tipo base64Binary.
     *
     * @return array{estado: string, mensajes: array}
     */
    public function recepcion(int $ambiente, string $xmlFirmado): array
    {
        $resp = $this->cliente($ambiente, 'recepcion')->validarComprobante(['xml' => $xmlFirmado]);
        $r = $this->get($resp, 'RespuestaRecepcionComprobante');

        $mensajes = [];
        foreach ($this->lista($this->get($r, 'comprobantes', 'comprobante')) as $comprobante) {
            $mensajes = array_merge($mensajes, $this->mensajes($this->get($comprobante, 'mensajes')));
        }

        return [
            'estado'   => strtoupper(trim((string) $this->get($r, 'estado'))),
            'mensajes' => $mensajes,
        ];
    }

    /**
     * Autorizacion por clave de acceso.
     *
     * @return array{encontrado: bool, estado: ?string, numeroAutorizacion: ?string, fechaAutorizacion: ?string, ambiente: ?string, comprobante: ?string, mensajes: array}
     */
    public function autorizacion(int $ambiente, string $claveAcceso): array
    {
        $resp = $this->cliente($ambiente, 'autorizacion')->autorizacionComprobante(['claveAccesoComprobante' => $claveAcceso]);
        $r = $this->get($resp, 'RespuestaAutorizacionComprobante');

        $autorizaciones = $this->lista($this->get($r, 'autorizaciones', 'autorizacion'));
        if (!$autorizaciones) {
            return [
                'encontrado' => false, 'estado' => null, 'numeroAutorizacion' => null,
                'fechaAutorizacion' => null, 'ambiente' => null, 'comprobante' => null, 'mensajes' => [],
            ];
        }

        // El SRI devuelve el ultimo estado; si hubiera varios, preferimos uno AUTORIZADO
        $elegida = end($autorizaciones);
        foreach ($autorizaciones as $a) {
            if (strtoupper(trim((string) $this->get($a, 'estado'))) === 'AUTORIZADO') {
                $elegida = $a;
                break;
            }
        }

        return [
            'encontrado'         => true,
            'estado'             => strtoupper(trim((string) $this->get($elegida, 'estado'))),
            'numeroAutorizacion' => trim((string) $this->get($elegida, 'numeroAutorizacion')),
            'fechaAutorizacion'  => trim((string) $this->get($elegida, 'fechaAutorizacion')),
            'ambiente'           => trim((string) $this->get($elegida, 'ambiente')),
            'comprobante'        => (string) $this->get($elegida, 'comprobante'),
            'mensajes'           => $this->mensajes($this->get($elegida, 'mensajes')),
        ];
    }

    private function cliente(int $ambiente, string $servicio): SoapClient
    {
        $clave = "{$ambiente}-{$servicio}";

        if (!isset($this->clientes[$clave])) {
            ini_set('default_socket_timeout', (string) $this->timeout);

            $ssl = [];
            if ($this->ciphers) {
                $ssl['ciphers'] = $this->ciphers;
            }

            $this->clientes[$clave] = new SoapClient($this->wsdl[$ambiente][$servicio], [
                'exceptions'         => true,
                'trace'              => false,
                'connection_timeout' => $this->timeout,
                'cache_wsdl'         => WSDL_CACHE_DISK,
                'user_agent'         => 'ERP-FacturacionElectronica',
                'stream_context'     => stream_context_create([
                    'http' => ['timeout' => $this->timeout],
                    'ssl'  => $ssl,
                ]),
            ]);
        }

        return $this->clientes[$clave];
    }

    /** Acceso seguro a propiedades anidadas (el SRI manda "" en vez de nodos vacios). */
    private function get(mixed $obj, string ...$ruta): mixed
    {
        foreach ($ruta as $p) {
            if (!is_object($obj) || !isset($obj->$p)) {
                return null;
            }
            $obj = $obj->$p;
        }

        return $obj;
    }

    /** SOAP devuelve objeto si hay uno y arreglo si hay varios. */
    private function lista(mixed $x): array
    {
        if ($x === null || $x === '') {
            return [];
        }

        return is_array($x) ? $x : [$x];
    }

    private function mensajes(mixed $nodoMensajes): array
    {
        $out = [];
        foreach ($this->lista($this->get($nodoMensajes, 'mensaje')) as $m) {
            $out[] = [
                'identificador'        => trim((string) $this->get($m, 'identificador')),
                'mensaje'              => trim((string) $this->get($m, 'mensaje')),
                'informacionAdicional' => trim((string) $this->get($m, 'informacionAdicional')),
                'tipo'                 => trim((string) $this->get($m, 'tipo')),
            ];
        }

        return $out;
    }
}