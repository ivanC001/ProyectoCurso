<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guarda cuándo pasó cada persona por la plataforma por última vez: es el «último ingreso»
 * que ve el administrador en el panel.
 */
class RegistrarVisita
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario instanceof User) {
            $usuario->registrarVisita();
        }

        return $next($request);
    }
}
