<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Events\Login;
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
        Gate::define('ver-curso', fn (User $user) => $user->puedeVerCurso());
        Gate::define('administrar', fn (User $user) => $user->es_admin);

        // Login salta al entrar con contraseña y también al volver con la cookie de «recordarme».
        Event::listen(function (Login $evento) {
            if ($evento->user instanceof User) {
                $evento->user->registrarLogin();
            }
        });

        // /admin/usuarios/crear y /admin/usuarios/{id}/editar en vez de create y edit.
        Route::resourceVerbs(['create' => 'crear', 'edit' => 'editar']);
    }
}
