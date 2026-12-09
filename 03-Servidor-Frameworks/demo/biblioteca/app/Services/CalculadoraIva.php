<?php

namespace App\Services;

use InvalidArgumentException;

// Servicio con lógica de negocio pura: perfecto para tests unitarios.
// El Service Container de Laravel lo crea solo y se lo da a quien lo pida.
class CalculadoraIva
{
    public function __construct(private float $porcentaje = 21.0) {}

    public function conIva(float $base): float
    {
        // Caso límite que propuso la IA al pedirle tests: ¿y si la base es negativa?
        if ($base < 0) {
            throw new InvalidArgumentException('La base no puede ser negativa.');
        }

        return round($base * (1 + $this->porcentaje / 100), 2);
    }
}
