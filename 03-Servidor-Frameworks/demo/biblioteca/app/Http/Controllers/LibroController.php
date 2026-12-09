<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LibroController extends Controller
{
    private float $inicio;

    // SIN eager loading: el problema N+1
    public function sinEager(): View
    {
        $this->empezarAMedir();
        $libros = Libro::orderBy('titulo')->get();                // 1 consulta...

        return $this->pintar($libros, conEager: false);           // ...+ 1 más por CADA libro
    }

    // CON eager loading: la lista de la compra
    public function conEager(): View
    {
        $this->empezarAMedir();
        $libros = Libro::with('autor')->orderBy('titulo')->get(); // 2 consultas en total

        return $this->pintar($libros, conEager: true);
    }

    private function empezarAMedir(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->inicio = microtime(true);
    }

    private function pintar(Collection $libros, bool $conEager): View
    {
        // Aquí está la trampa: si el autor no se cargó antes, cada $libro->autor hace otra consulta
        $filas = $libros->map(fn (Libro $libro) => [
            'titulo' => $libro->titulo,
            'autor' => $libro->autor->nombre,
            'anio' => $libro->anio,
        ]);

        return view('libros', [
            'conEager' => $conEager,
            'consultas' => count(DB::getQueryLog()),
            'milisegundos' => round((microtime(true) - $this->inicio) * 1000, 1),
            'total' => $filas->count(),
            'filas' => $filas->take(10),
        ]);
    }
}
