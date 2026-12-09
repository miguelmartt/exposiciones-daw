<?php

namespace Tests\Feature;

use Tests\TestCase;

class InicioEIvaTest extends TestCase
{
    public function test_la_portada_carga(): void
    {
        $this->get('/')->assertOk()->assertSee('Demo del Tema 7');
    }

    public function test_el_container_inyecta_la_calculadora_de_iva(): void
    {
        $this->getJson('/iva/100')
            ->assertOk()
            ->assertJsonPath('total', 121);
    }
}
