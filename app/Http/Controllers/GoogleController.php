<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * «Continuar con Google»: sirve tanto para registrarse como para entrar.
 */
class GoogleController extends Controller
{
    /** Si faltan las credenciales en el .env, el botón no aparece y estas rutas dan 404. */
    public static function activo(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function redirigir(Request $request): RedirectResponse
    {
        abort_unless(self::activo(), 404);

        // Google solo acepta las direcciones de vuelta que están en Cloud Console, y esas son las
        // de APP_URL. Si el sitio se abrió con otra (127.0.0.1 en vez de localhost, www…), primero
        // se pasa a la de APP_URL: así la vuelta coincide y al regresar la sesión es la misma.
        // Solo se compara el host (no http/https), para no entrar en bucle detrás de un proxy.
        $hostApp = parse_url((string) config('app.url'), PHP_URL_HOST);
        $puertoApp = parse_url((string) config('app.url'), PHP_URL_PORT);
        $esperado = $hostApp.($puertoApp ? ':'.$puertoApp : '');

        if ($hostApp && strcasecmp($request->getHttpHost(), $esperado) !== 0) {
            return redirect()->away($this->enApp(route('google', [], false)));
        }

        return $this->google()->redirect();
    }

    public function volver(Request $request): RedirectResponse
    {
        abort_unless(self::activo(), 404);

        try {
            $google = $this->google()->user();
        } catch (Throwable $e) {
            report($e);

            return $this->error('No se pudo entrar con Google. Inténtalo otra vez.');
        }

        $email = Str::lower(trim((string) $google->getEmail()));

        if ($email === '' || ! ($google->user['email_verified'] ?? false)) {
            return $this->error('Tu cuenta de Google no tiene un correo confirmado. Regístrate con tu correo.');
        }

        $usuario = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $email)->first();

        if ($usuario === null) {
            $usuario = User::create([
                'name' => $google->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'tiene_acceso' => false,
                'es_admin' => false,
            ]);
        } elseif (! $usuario->usaGoogle() && ! $usuario->hasVerifiedEmail()) {
            // Había una cuenta con este correo creada con contraseña, y el registro no comprueba
            // que el correo sea de quien lo escribe: pudo registrarla otra persona. Google sí lo
            // comprueba, así que se le quita la contraseña y se cierran sus sesiones antes de
            // vincularla, para que no quede una puerta abierta a quien usó un correo ajeno.
            // (Las cuentas creadas por el administrador o que recuperaron su contraseña por
            // correo conservan la suya.)
            $usuario->password = null;
            $usuario->cerrarSesiones();
        }

        $usuario->google_id ??= $google->getId();
        $usuario->email_verified_at ??= now();
        // La foto de su cuenta de Google, para el menú de arriba. Se renueva en cada entrada
        // porque Google cambia la dirección cuando la persona cambia de foto.
        $foto = (string) $google->getAvatar();
        if (str_starts_with($foto, 'https://')) {
            $usuario->avatar = $foto;
        }
        $usuario->save();

        Auth::login($usuario, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('curso'));
    }

    /**
     * La dirección de vuelta es APP_URL + /api/auth/google/callback: la misma que está en Google
     * Cloud Console (http://localhost:8000/… en el ordenador, https://blockersgroup.com/… en la
     * VPS). Si GOOGLE_REDIRECT_URI trae una dirección completa, se usa esa tal cual.
     *
     * @return \Laravel\Socialite\Two\AbstractProvider
     */
    private function google()
    {
        $google = Socialite::driver('google');
        $forzada = (string) config('services.google.redirect');

        return str_starts_with($forzada, 'http')
            ? $google
            : $google->redirectUrl($this->enApp(route('google.callback', [], false)));
    }

    /** Una ruta del sitio con la dirección de APP_URL delante. */
    private function enApp(string $ruta): string
    {
        return rtrim((string) config('app.url'), '/').$ruta;
    }

    private function error(string $mensaje): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $mensaje]);
    }
}
