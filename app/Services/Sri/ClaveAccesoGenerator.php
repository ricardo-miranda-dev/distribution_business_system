<?php

namespace App\Services\Sri;

use Carbon\CarbonInterface;
use InvalidArgumentException;

class ClaveAccesoGenerator
{
    /**
     * Estructura (49 digitos):
     * ddmmaaaa(8) tipoComprobante(2) ruc(13) ambiente(1) serie(6) secuencial(9)
     * codigoNumerico(8) tipoEmision(1) digitoVerificador(1)
     */
    public function generar(
        CarbonInterface $fechaEmision,
        string $tipoComprobante,
        string $ruc,
        int $ambiente,
        string $establecimiento,
        string $puntoEmision,
        string $secuencial,
        ?string $codigoNumerico = null,
        string $tipoEmision = '1'
    ): string {
        $codigoNumerico ??= str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT);

        $base = $fechaEmision->format('dmY')
            . $this->exacto($tipoComprobante, 2, 'tipoComprobante')
            . $this->exacto($ruc, 13, 'ruc')
            . $this->exacto((string) $ambiente, 1, 'ambiente')
            . $this->exacto($establecimiento, 3, 'establecimiento')
            . $this->exacto($puntoEmision, 3, 'puntoEmision')
            . $this->exacto(str_pad($secuencial, 9, '0', STR_PAD_LEFT), 9, 'secuencial')
            . $this->exacto($codigoNumerico, 8, 'codigoNumerico')
            . $this->exacto($tipoEmision, 1, 'tipoEmision');

        return $base . self::digitoVerificador($base);
    }

    public static function digitoVerificador(string $base): int
    {
        $factor = 2;
        $suma = 0;

        foreach (array_reverse(str_split($base)) as $digito) {
            $suma += ((int) $digito) * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }

        $dv = 11 - ($suma % 11);

        return match ($dv) {
            11 => 0,
            10 => 1,
            default => $dv,
        };
    }

    public static function esValida(string $clave): bool
    {
        return preg_match('/^\d{49}$/', $clave) === 1
            && self::digitoVerificador(substr($clave, 0, 48)) === (int) $clave[48];
    }

    private function exacto(string $valor, int $largo, string $campo): string
    {
        if (!ctype_digit($valor) || strlen($valor) !== $largo) {
            throw new InvalidArgumentException("{$campo} debe tener exactamente {$largo} digitos numericos (recibido: '{$valor}')");
        }

        return $valor;
    }
}