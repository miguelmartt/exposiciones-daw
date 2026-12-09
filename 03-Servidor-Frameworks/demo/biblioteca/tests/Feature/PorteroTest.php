<?php

namespace Tests\Feature;

use Tests\TestCase;

class PorteroTest extends TestCase
{
    public function test_un_menor_no_puede_entrar(): void
    {
        $this->get('/discoteca?edad=16')->assertForbidden();
    }

    public function test_sin_decir_la_edad_tampoco_se_entra(): void
    {
        $this->get('/discoteca')->assertForbidden();
    }

    public function test_un_mayor_de_edad_puede_entrar(): void
    {
        $this->get('/discoteca?edad=20')
            ->assertOk()
            ->assertSee('Bienvenido');
    }
}
