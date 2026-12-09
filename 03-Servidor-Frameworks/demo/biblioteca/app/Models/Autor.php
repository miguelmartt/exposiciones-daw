<?php

namespace App\Models;

use Database\Factories\AutorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo Eloquent: cada objeto Autor es una fila de la tabla "autores"
class Autor extends Model
{
    /** @use HasFactory<AutorFactory> */
    use HasFactory;

    protected $table = 'autores';

    protected $fillable = ['nombre', 'pais'];

    // Relación 1 a N: un autor tiene muchos libros
    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class);
    }
}
