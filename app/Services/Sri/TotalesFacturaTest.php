<?php

namespace Tests\Unit;

use App\Services\Sri\TotalesFactura;
use PHPUnit\Framework\TestCase;

class TotalesFacturaTest extends TestCase
{
    public function test_una_linea_sin_diferencia(): void
    {
        $t = TotalesFactura::calcular([
            ['cantidad' => 1, 'precio_venta' => 11.50, 'descuento' => 0],
        ]);

        $this->assertEqualsWithDelta(10.00, $t['totalSinImpuestos'], 0.0001);
        $this->assertEqualsWithDelta(1.50, $t['iva'], 0.0001);
        $this->assertEqualsWithDelta(11.50, $t['importeTotal'], 0.0001);
        $this->assertEqualsWithDelta(0.00, $t['diferencia_erp'], 0.0001);
    }

    public function test_dos_lineas_con_descuento_muestra_diferencia_de_un_centavo(): void
    {
        // Valores calculados de forma independiente (Python, redondeo half-up)
        $t = TotalesFactura::calcular([
            ['cantidad' => 3, 'precio_venta' => 10.00, 'descuento' => 0],
            ['cantidad' => 2, 'precio_venta' => 5.55,  'descuento' => 0.50],
        ]);

        $this->assertEqualsWithDelta(8.695652, $t['detalles'][0]['precioUnitario'], 0.0000001);
        $this->assertEqualsWithDelta(26.09, $t['detalles'][0]['precioTotalSinImpuesto'], 0.0001);
        $this->assertEqualsWithDelta(9.22, $t['detalles'][1]['precioTotalSinImpuesto'], 0.0001);
        $this->assertEqualsWithDelta(0.43, $t['totalDescuento'], 0.0001);
        $this->assertEqualsWithDelta(35.31, $t['totalSinImpuestos'], 0.0001);
        $this->assertEqualsWithDelta(5.30, $t['iva'], 0.0001);
        $this->assertEqualsWithDelta(5.29, $t['iva_suma_lineas'], 0.0001);
        $this->assertEqualsWithDelta(40.61, $t['importeTotal'], 0.0001);
        $this->assertEqualsWithDelta(40.60, $t['total_erp'], 0.0001);
        $this->assertEqualsWithDelta(0.01, $t['diferencia_erp'], 0.0001);
    }
}
