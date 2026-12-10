<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Registro con correo y contraseña. La cuenta queda lista al momento, sin enlace de
 * confirmación, pero nace sin acceso al curso: lo da el administrador cuando la persona se
 * inscribe.
 */
class RegistroController extends Controller
{
    public function create(): View
    {
        return view('auth.registro');
    }

    /** Intentos de registro por minuto desde una misma conexión, contando los que tienen errores. */
    private const INTENTOS = 10;

    public function store(Request $request): RedirectResponse
    {
        // Frena a quien intente crear cuentas en serie, pero sin la página de error en inglés:
        // la persona vuelve al formulario con lo que escribió y un aviso de cuánto esperar.
        $clave = 'registro|'.$request->ip();
        if (RateLimiter::tooManyAttempts($clave, self::INTENTOS)) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Demasiados intentos seguidos. Espera '.RateLimiter::availableIn($clave).' segundos y vuelve a intentarlo.']);
        }
        RateLimiter::hit($clave, 60);

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        // rfc: que esté bien escrito. dns: que el dominio exista y pueda recibir correo (atrapa
        // dominios inventados o mal escritos que no existen).
        $reglaCorreo = config('curso.registro.validar_dominio') ? 'email:rfc,dns' : 'email:rfc';

        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', $reglaCorreo, 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ]);

        $usuario = User::create([
            'name' => trim($datos['name']),
            'email' => $datos['email'],
            'password' => $datos['password'],
            'tiene_acceso' => false,
            'es_admin' => false,
        ]);

        event(new Registered($usuario));

        Auth::login($usuario);
        $request->session()->regenerate();

        // Sin acceso todavía, el curso le enseña el aviso con el botón de WhatsApp.
        return redirect()->route('curso')->with('ok', 'Listo, tu cuenta quedó creada.');
    }
}
