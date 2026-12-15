<?php

namespace App\Http\Controllers;

use App\Support\DatosPersonales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * «Mi perfil»: los datos de la persona y los que hacen falta para su certificado (nombre
 * completo y documento), y su contraseña. El correo no se cambia aquí: es con lo que entra y
 * lo que el administrador usa para reconocerla.
 */
class PerfilController extends Controller
{
    public function editar(Request $request): View
    {
        return view('perfil', ['usuario' => $request->user()]);
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $datos = DatosPersonales::validar($request, reglasExtra: [
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->fill($datos)->save();

        return redirect()->route('perfil')->with('ok', 'Se guardaron tus datos.');
    }

    /**
     * Cambiar la contraseña (pide la actual) o crear una quien entró siempre con Google.
     */
    public function clave(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $tieneClave = filled($usuario->password);

        $request->validate([
            'clave_actual' => $tieneClave ? ['required', 'current_password'] : ['nullable'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'clave_actual.current_password' => 'La contraseña actual no es correcta.',
        ], [
            'clave_actual' => 'contraseña actual',
        ]);

        $usuario->password = $request->input('password');
        $usuario->save();
        // Los demás dispositivos donde tuviera la sesión abierta quedan fuera.
        $usuario->cerrarSesiones();

        return redirect()->route('perfil')->with('ok-clave', $tieneClave
            ? 'Listo, cambiaste tu contraseña.'
            : 'Listo: ya puedes entrar también con tu correo y esta contraseña.');
    }
}
