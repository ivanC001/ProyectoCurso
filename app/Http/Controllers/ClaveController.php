<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as ReglaClave;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * «Olvidé mi contraseña»: se pide un enlace por correo y con él se elige una nueva. También
 * le sirve a quien se registró con Google y quiere poder entrar con contraseña.
 */
class ClaveController extends Controller
{
    public function pedir(): View
    {
        return view('auth.olvide');
    }

    public function enviar(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate(['email' => ['required', 'string', 'email']]);

        $estado = Password::sendResetLink($request->only('email'));

        if ($estado === Password::RESET_THROTTLED) {
            throw ValidationException::withMessages(['email' => __($estado)]);
        }

        // Mismo mensaje haya o no una cuenta con ese correo: así nadie averigua quién está registrado.
        return back()->with('ok', __(Password::RESET_LINK_SENT));
    }

    public function formulario(Request $request, string $token): View
    {
        return view('auth.nueva-clave', ['token' => $token, 'email' => (string) $request->query('email', '')]);
    }

    public function guardar(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', ReglaClave::min(8)],
        ]);

        $estado = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $usuario, string $clave) {
                $usuario->password = $clave;
                // Abrió el enlace que llegó a su correo: el correo es suyo.
                $usuario->email_verified_at ??= now();
                // Quien tuviera la contraseña vieja deja de estar dentro.
                $usuario->cerrarSesiones();

                event(new PasswordReset($usuario));
            }
        );

        if ($estado !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => __($estado)]);
        }

        return redirect()->route('login')->with('ok', __($estado));
    }
}
