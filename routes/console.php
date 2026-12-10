<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/*
| El primer administrador se crea desde la terminal; los demás, desde el panel /admin.
| También sirve para devolverle el permiso de administrador a una cuenta que ya existe.
*/
Artisan::command('curso:admin', function () {
    $email = Str::lower(trim(text(
        label: 'Correo del administrador',
        required: true,
        validate: fn (string $valor) => filter_var(trim($valor), FILTER_VALIDATE_EMAIL) ? null : 'Escribe un correo válido.',
    )));

    if ($usuario = User::where('email', $email)->first()) {
        if (! confirm("Ya existe la cuenta de {$usuario->name}. ¿Darle permiso de administrador?")) {
            return 1;
        }

        // Quien da el permiso responde por ese correo: no necesita confirmarse.
        $usuario->email_verified_at ??= now();
        $usuario->forceFill(['es_admin' => true, 'tiene_acceso' => true])->save();
        $this->info("Listo: {$email} ya entra al panel en /admin.");

        return 0;
    }

    $nombre = text(label: 'Nombre', required: true);
    $clave = password(
        label: 'Contraseña (mínimo 8 caracteres)',
        required: true,
        validate: fn (string $valor) => mb_strlen($valor) >= 8 ? null : 'Debe tener al menos 8 caracteres.',
    );

    User::create([
        'name' => $nombre,
        'email' => $email,
        'password' => $clave,
        'tiene_acceso' => true,
        'es_admin' => true,
    ])->markEmailAsVerified();

    $this->info("Listo: entra con {$email} y gestiona a las personas en /admin.");

    return 0;
})->purpose('Crea la cuenta de administrador del curso (o da ese permiso a una que ya existe)');
