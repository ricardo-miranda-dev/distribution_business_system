<?php

namespace App\Support;

/**
 * Cálculo ERP: precios almacenados y sumados con IVA (PVP).
 * Subtotal sin IVA = total_con_iva / 1.15; IVA = total - subtotal_sin_iva.
 */
class CalculoIva
{
    public const FACTOR = 1.15;

    public const TASA = 0.15;

    public static function subtotalLineaConIva(float $cantidad, float $precioPvp, float $descuento = 0): float
    {
        return round(($cantidad * $precioPvp) - $descuento, 2);
    }

    public static function totalesDesdeLineasConIva(array $subtotalesLineaConIva): array
    {
        $total = round(array_sum($subtotalesLineaConIva), 2);
        $subtotalSinIva = round($total / self::FACTOR, 2);
        $iva = round($total - $subtotalSinIva, 2);

        return [
            'subtotal_sin_iva' => $subtotalSinIva,
            'iva' => $iva,
            'total' => $total,
        ];
    }

    public static function precioSinIvaVisual(float $precioPvp): float
    {
        return round($precioPvp / self::FACTOR, 2);
    }

    public static function subtotalLineaSinIvaVisual(float $cantidad, float $precioPvp, float $descuento = 0): float
    {
        return round(self::subtotalLineaConIva($cantidad, $precioPvp, $descuento) / self::FACTOR, 2);
    }

    /**
     * @param  iterable<object|array>  $lineas  Con cantidad, precio_venta (PVP), descuento
     */
    public static function totalesDesdeDetalle(iterable $lineas): array
    {
        $subtotales = [];

        foreach ($lineas as $linea) {
            $cantidad = (float) (is_array($linea) ? $linea['cantidad'] : $linea->cantidad);
            $pvp = (float) (is_array($linea) ? $linea['precio_venta'] : $linea->precio_venta);
            $descuento = (float) (is_array($linea) ? ($linea['descuento'] ?? 0) : ($linea->descuento ?? 0));

            $subtotales[] = self::subtotalLineaConIva($cantidad, $pvp, $descuento);
        }

        return self::totalesDesdeLineasConIva($subtotales);
    }
}
