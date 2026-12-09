<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // 50 autores con 3 libros cada uno = 150 libros
    public function run(): void
    {
        Autor::factory(50)
            ->has(Libro::factory()->count(3))
            ->create();
    }
}
