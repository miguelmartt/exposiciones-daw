<?php

namespace Tests\Unit;

use App\Services\CalculadoraIva;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

// Tests UNITARIOS: prueban una clase aislada, sin base de datos ni HTTP. Tardan milisegundos.
class CalculadoraIvaTest extends TestCase
{
    public function test_suma_el_21_por_ciento(): void
    {
        // 1. Preparar
        $calculadora = new CalculadoraIva;

        // 2. Actuar
        $total = $calculadora->conIva(100);

        // 3. Comprobar
        $this->assertSame(121.0, $total);
    }

    public function test_redondea_a_dos_decimales(): void
    {
        $this->assertSame(12.09, (new CalculadoraIva)->conIva(9.99));
    }

    // ---- Casos límite que propuso la IA al pedirle «tests para conIva()» ----

    public function test_una_base_de_cero_da_cero(): void
    {
        $this->assertSame(0.0, (new CalculadoraIva)->conIva(0));
    }

    public function test_una_base_negativa_lanza_una_excepcion(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new CalculadoraIva)->conIva(-5);
    }

    public function test_acepta_otro_porcentaje_de_iva(): void
    {
        $this->assertSame(110.0, (new CalculadoraIva(10))->conIva(100));
    }

    public function test_funciona_con_cantidades_enormes(): void
    {
        $this->assertSame(1210000000.0, (new CalculadoraIva)->conIva(1000000000));
    }
}
