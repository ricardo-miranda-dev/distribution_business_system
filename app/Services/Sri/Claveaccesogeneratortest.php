<?php

namespace Tests\Unit;

use App\Services\Sri\ClaveAccesoGenerator;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ClaveAccesoGeneratorTest extends TestCase
{
    public function test_genera_clave_de_49_digitos_con_dv_esperado(): void
    {
        // Vector calculado de forma independiente (Python): base de 48 digitos, DV = 3
        $clave = (new ClaveAccesoGenerator())->generar(
            Carbon::create(2026, 10, 6),
            '01',
            '1790012345001',
            1,
            '001',
            '001',
            '123',
            '12345678'
        );

        $this->assertSame('0610202601179001234500110010010000001231234567813', $clave);
        $this->assertTrue(ClaveAccesoGenerator::esValida($clave));
    }

    public function test_detecta_clave_alterada(): void
    {
        $this->assertFalse(ClaveAccesoGenerator::esValida('0610202601179001234500110010010000001231234567814'));
    }

    public function test_rechaza_ruc_con_largo_incorrecto(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new ClaveAccesoGenerator())->generar(Carbon::now(), '01', '179001234', 1, '001', '001', '1');
    }
}