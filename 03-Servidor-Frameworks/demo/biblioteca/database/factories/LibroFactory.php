<?php

namespace Database\Factories;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Fábrica de libros de prueba con títulos inventados en español
 *
 * @extends Factory<Libro>
 */
class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        $principio = ['La sombra', 'El jardín', 'La ciudad', 'El silencio', 'La memoria', 'El viaje', 'La isla', 'El laberinto', 'La casa', 'El último verano'];
        $final = ['del viento', 'de los espejos', 'de la niebla', 'sin nombre', 'perdida', 'de papel', 'del tiempo', 'de cristal', 'junto al mar', 'de las palabras'];

        return [
            'autor_id' => Autor::factory(),
            'titulo' => fake()->randomElement($principio).' '.fake()->randomElement($final),
            'anio' => fake()->numberBetween(1880, 2025),
            'precio' => fake()->randomFloat(2, 8, 35),
        ];
    }
}
