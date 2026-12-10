<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Carga la cuenta de administrador con los datos ADMIN_EMAIL y ADMIN_PASSWORD del .env
     * (ver config/curso.php). Sin esos datos no crea nada.
     *
     * Se puede correr las veces que haga falta: si la cuenta ya existe solo se asegura de que
     * siga siendo administradora y no toca su contraseña, así que no deshace un cambio de
     * contraseña hecho desde el panel.
     */
    public function run(): void
    {
        $admin = config('curso.admin');

        if (blank($admin['email']) || blank($admin['password'])) {
            $this->command?->warn('No se creó el administrador: faltan ADMIN_EMAIL y ADMIN_PASSWORD en el .env.');

            return;
        }

        $email = Str::lower(trim($admin['email']));
        $usuario = User::firstOrNew(['email' => $email]);

        if (! $usuario->exists) {
            $usuario->name = $admin['nombre'];
            $usuario->password = $admin['password'];
        }

        // El correo del administrador se da por bueno: no pasa por la confirmación.
        $usuario->email_verified_at ??= now();
        $usuario->forceFill(['es_admin' => true, 'tiene_acceso' => true])->save();

        $this->command?->info(($usuario->wasRecentlyCreated ? 'Creado' : 'Ya existía').": {$email} es administrador.");
    }
}
