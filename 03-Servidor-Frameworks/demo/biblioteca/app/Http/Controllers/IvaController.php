<?php

namespace App\Http\Controllers;

use App\Services\CalculadoraIva;
use Illuminate\Http\JsonResponse;

class IvaController extends Controller
{
    // Inyección de dependencias: no escribo "new CalculadoraIva()".
    // Pido el objeto en los parámetros y el Service Container me lo da hecho.
    public function __invoke(CalculadoraIva $calculadora, float $base): JsonResponse
    {
        return response()->json([
            'base' => $base,
            'total' => $calculadora->conIva($base),
        ]);
    }
}
