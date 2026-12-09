<?php

namespace App\Models;

use Database\Factories\LibroFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo Eloquent: cada objeto Libro es una fila de la tabla "libros"
class Libro extends Model
{
    /** @use HasFactory<LibroFactory> */
    use HasFactory;

    protected $table = 'libros';

    protected $fillable = ['autor_id', 'titulo', 'anio', 'precio'];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'precio' => 'float',
        ];
    }

    // Relación inversa: cada libro pertenece a un autor
    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class);
    }
}
