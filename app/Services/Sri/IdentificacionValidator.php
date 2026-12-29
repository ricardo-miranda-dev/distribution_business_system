<?php

namespace App\Services\Sri;

/**
 * Validaciones locales conservadoras: solo rechazan lo que con certeza es invalido.
 * El SRI sigue siendo la autoridad final.
 */
class IdentificacionValidator
{
    public static function cedulaValida(string $c): bool
    {
        if (!preg_match('/^\d{10}$/', $c) || !self::provinciaValida($c)) {
            return false;
        }
        if ((int) $c[2] > 5) {
            return false;
        }

        $suma = 0;
        for ($i = 0; $i < 9; $i++) {
            $v = (int) $c[$i] * ($i % 2 === 0 ? 2 : 1);
            $suma += $v > 9 ? $v - 9 : $v;
        }

        return ((10 - ($suma % 10)) % 10) === (int) $c[9];
    }

    /**
     * Personas naturales (tercer digito < 6): cedula valida + establecimiento >= 001.
     * Sociedades (9) y publicas (6): solo formato, para no bloquear RUC reales
     * que no cumplan el modulo 11.
     */
    public static function rucValido(string $r): bool
    {
        if (!preg_match('/^\d{13}$/', $r) || !self::provinciaValida($r)) {
            return false;
        }

        $tercero = (int) $r[2];

        if ($tercero < 6) {
            return self::cedulaValida(substr($r, 0, 10)) && (int) substr($r, 10, 3) >= 1;
        }

        if ($tercero === 6) {
            return (int) substr($r, 9, 4) >= 1;
        }

        if ($tercero === 9) {
            return (int) substr($r, 10, 3) >= 1;
        }

        return false;
    }

    private static function provinciaValida(string $n): bool
    {
        $prov = (int) substr($n, 0, 2);

        return ($prov >= 1 && $prov <= 24) || $prov === 30;
    }
}