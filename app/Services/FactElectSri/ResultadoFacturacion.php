<?php

namespace App\Services\FactElectSri;

use App\Models\ComprobanteElectronico;

class ResultadoFacturacion
{
    /** @param array<int,array{tipo:string,identificador:string,mensaje:string,informacionAdicional?:string}> $mensajes */
    public function __construct(
        public readonly bool $ok,
        public readonly string $estado,
        public readonly ?ComprobanteElectronico $comprobante = null,
        public readonly array $mensajes = [],
        public readonly ?string $error = null,
        public readonly array $pasos = [],
    ) {}

    public function autorizado(): bool
    {
        return $this->estado === ComprobanteElectronico::ESTADO_AUTORIZADO;
    }

    public function pendiente(): bool
    {
        return in_array($this->estado, [
            ComprobanteElectronico::ESTADO_RECIBIDO,
            ComprobanteElectronico::ESTADO_PENDIENTE,
        ], true);
    }

    public function rechazado(): bool
    {
        return $this->estado === ComprobanteElectronico::ESTADO_RECHAZADO;
    }

    public function descripcion(): string
    {
        return match ($this->estado) {
            ComprobanteElectronico::ESTADO_GENERADO   => 'XML generado (sin firmar)',
            ComprobanteElectronico::ESTADO_FIRMADO    => 'XML firmado (sin enviar)',
            ComprobanteElectronico::ESTADO_RECIBIDO   => 'Recibido por el SRI, esperando autorizacion',
            ComprobanteElectronico::ESTADO_AUTORIZADO => 'Autorizado por el SRI',
            ComprobanteElectronico::ESTADO_RECHAZADO  => 'Rechazado por el SRI',
            ComprobanteElectronico::ESTADO_PENDIENTE  => 'Pendiente (sin confirmacion del SRI)',
            default                                    => 'Estado desconocido',
        };
    }
}