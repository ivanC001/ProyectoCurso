<?php

namespace App\Providers;

use App\Http\Controllers\DatosController;
use App\Models\User;
use App\Support\Curso;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Se consultan en cada petición, así que quitar el acceso desde el panel
        // corta también los videos de quien ya tenía la sesión abierta.
        // Un video: con acceso, todo el curso; sin acceso, solo los de muestra (curso.libres).
        Gate::define('ver-video', fn (User $user, string $id) => $user->puedeVerCurso() || in_array($id, Curso::libres(), true));
        Gate::define('administrar', fn (User $user) => $user->es_admin);

        // Login salta al entrar con contraseña y también al volver con la cookie de «recordarme».
        // Si le faltan sus datos, se marca la sesión para pedírselos (App\Http\Middleware\PedirDatos).
        Event::listen(function (Login $evento) {
            if ($evento->user instanceof User) {
                $evento->user->registrarLogin();

                if (! $evento->user->datosCompletos() && app()->bound('session.store')) {
                    session()->put(DatosController::MARCA, true);
                }
            }
        });

        // /admin/usuarios/crear y /admin/usuarios/{id}/editar en vez de create y edit.
        Route::resourceVerbs(['create' => 'crear', 'edit' => 'editar']);

        // El único correo que manda la plataforma, en español.
        ResetPassword::toMailUsing(fn (User $usuario, string $token) => (new MailMessage)
            ->subject('Cambia tu contraseña · Curso Growth Partner')
            ->greeting("Hola, {$usuario->name}")
            ->line('Alguien (esperamos que tú) pidió cambiar la contraseña de tu cuenta del curso.')
            ->action('Elegir una contraseña nueva', route('password.reset', [
                'token' => $token,
                'email' => $usuario->getEmailForPasswordReset(),
            ]))
            ->line('El enlace vale '.config('auth.passwords.users.expire', 60).' minutos. Si no lo pediste, ignora este mensaje: tu contraseña sigue igual.')
            ->salutation('El equipo de Blockers'));
    }
}
