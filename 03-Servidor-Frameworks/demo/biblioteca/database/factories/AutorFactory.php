<?php

namespace Database\Factories;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Fábrica de autores de prueba (datos inventados con Faker)
 *
 * @extends Factory<Autor>
 */
class AutorFactory extends Factory
{
    protected $model = Autor::class;

    public function definition(): array
    {
        return [
            'nombre' => fake('es_ES')->name(),
            'pais' => fake()->randomElement(['España', 'México', 'Argentina', 'Chile', 'Colombia', 'Perú', 'Uruguay']),
        ];
    }
}
