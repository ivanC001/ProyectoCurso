<?php

namespace App\Http\Middleware;

use App\Http\Controllers\DatosController;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Recién iniciada la sesión (con contraseña, con Google, al registrarse o al volver con
 * «recordarme»), si a la persona le faltan sus datos se la lleva a «Completa tus datos» antes de
 * seguir. Guarda a dónde iba para mandarla ahí después de guardar o de saltar.
 *
 * Solo se fija en páginas normales (GET y no JSON) y deja pasar los videos, el avance, el perfil,
 * la página de venta y la propia página de los datos.
 */
class PedirDatos
{
    private const LIBRES = ['datos', 'datos.*', 'perfil', 'perfil.*', 'logout', 'video', 'progreso', 'venta'];

    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario instanceof User
            && $request->hasSession()
            && $request->session()->get(DatosController::MARCA)
            && $request->isMethod('GET')
            && ! $request->expectsJson()
            && ! $request->routeIs(...self::LIBRES)) {
            if ($usuario->datosCompletos()) {
                $request->session()->forget(DatosController::MARCA);
            } else {
                $request->session()->put('url.intended', $request->fullUrl());
                // El aviso que traía (por ejemplo «Listo, tu cuenta quedó creada») llega a la página de los datos.
                $request->session()->reflash();

                return redirect()->route('datos');
            }
        }

        return $next($request);
    }
}
