<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware = el portero de la discoteca: revisa la petición ANTES de que llegue al controlador
class Portero
{
    public function handle(Request $request, Closure $next): Response
    {
        if ((int) $request->query('edad', 0) < 18) {
            abort(403, 'Prohibido el paso: hay que tener 18 años.');
        }

        return $next($request); // Puede pasar: sigue hacia el controlador
    }
}
