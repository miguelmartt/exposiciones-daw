<?php

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// Tests de INTEGRACIÓN: simulan una petición HTTP de verdad contra una base de datos de pruebas
class LibrosTest extends TestCase
{
    use RefreshDatabase; // Base de datos limpia en cada test

    private function crearTreintaLibros(): void
    {
        Autor::factory(10)->has(Libro::factory()->count(3))->create();
    }

    public function test_la_lista_responde_200_y_muestra_los_libros(): void
    {
        $this->crearTreintaLibros();
        $primero = Libro::orderBy('titulo')->first();

        $this->get('/con-eager')
            ->assertOk()
            ->assertSee($primero->titulo);
    }

    // Este test vigila el rendimiento: si alguien quita el with('autor'), se pone en rojo
    public function test_con_eager_loading_solo_hace_2_consultas(): void
    {
        $this->crearTreintaLibros();
        DB::enableQueryLog();

        $this->get('/con-eager')->assertOk();

        $this->assertCount(2, DB::getQueryLog(), 'Ha vuelto el problema N+1: ¿alguien ha quitado el with()?');
    }

    public function test_sin_eager_loading_aparece_el_problema_n_mas_1(): void
    {
        $this->crearTreintaLibros();
        DB::enableQueryLog();

        $this->get('/sin-eager')->assertOk();

        $this->assertCount(31, DB::getQueryLog()); // 1 consulta + 30 libros
    }
}
