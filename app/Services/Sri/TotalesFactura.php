<?php

namespace App\Services\Sri;

use App\Support\CalculoIva;

/**
 * Convierte el detalle del ERP (precios PVP con IVA) a los valores sin IVA
 * que exige el XML del SRI, y compara el resultado contra el total del ERP.
 */
class TotalesFactura
{
    /**
     * @param iterable<object|array> $lineas  Cada linea con cantidad, precio_venta (PVP) y descuento (con IVA)
     */
    public static function calcular(iterable $lineas): array
    {
        $detalles = [];
        $base = 0.0;
        $descuento = 0.0;
        $ivaLineas = 0.0;

        foreach ($lineas as $l) {
            $cantidad = (float) (is_array($l) ? $l['cantidad'] : $l->cantidad);
            $pvp      = (float) (is_array($l) ? $l['precio_venta'] : $l->precio_venta);
            $desc     = (float) (is_array($l) ? ($l['descuento'] ?? 0) : ($l->descuento ?? 0));

            $baseLinea = CalculoIva::subtotalLineaSinIvaVisual($cantidad, $pvp, $desc);
            $descLinea = round($desc / CalculoIva::FACTOR, 2);
            $ivaLinea  = round($baseLinea * CalculoIva::TASA, 2);

            $detalles[] = [
                'cantidad'               => $cantidad,
                // El XML admite hasta 6 decimales: evita que cantidad x precio se desvie
                'precioUnitario'         => round($pvp / CalculoIva::FACTOR, 6),
                'descuento'              => $descLinea,
                'precioTotalSinImpuesto' => $baseLinea,
                'valorIva'               => $ivaLinea,
            ];

            $base      += $baseLinea;
            $descuento += $descLinea;
            $ivaLineas += $ivaLinea;
        }

        // Los totales de cabecera salen del MISMO calculo que el ERP (CalculoIva):
        // base = total/1.15 y IVA = total - base. Asi base + IVA = total exacto
        // (10.00 sigue siendo 10.00 y no 10.01).
        $erp      = CalculoIva::totalesDesdeDetalle($lineas);
        $totalErp = $erp['total'];
        $baseCab  = $erp['subtotal_sin_iva'];
        $ivaCab   = $erp['iva'];

        // El redondeo linea por linea puede sumar distinto a la cabecera: el residuo
        // (centavos) se absorbe en la linea de mayor valor para que el XML cuadre.
        if ($detalles) {
            $mayor = 0;
            foreach ($detalles as $i => $d) {
                if ($d['precioTotalSinImpuesto'] > $detalles[$mayor]['precioTotalSinImpuesto']) {
                    $mayor = $i;
                }
            }
            $detalles[$mayor]['precioTotalSinImpuesto'] = round($detalles[$mayor]['precioTotalSinImpuesto'] + ($baseCab - round($base, 2)), 2);
            $detalles[$mayor]['valorIva'] = round($detalles[$mayor]['valorIva'] + ($ivaCab - round($ivaLineas, 2)), 2);
        }

        $importe = round($baseCab + $ivaCab, 2);

        return [
            'detalles'          => $detalles,
            'totalSinImpuestos' => $baseCab,
            'totalDescuento'    => round($descuento, 2),
            'baseImponible'     => $baseCab,
            'iva'               => $ivaCab,
            'iva_suma_lineas'   => round($ivaLineas, 2),
            'importeTotal'      => $importe,
            'total_erp'         => $totalErp,
            // Si no es 0.00, el comprobante difiere del total cobrado en el ERP
            'diferencia_erp'    => round($importe - $totalErp, 2),
        ];
    }
}