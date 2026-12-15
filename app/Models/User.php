<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'tiene_acceso', 'es_admin',
    'nombre_completo', 'tipo_documento', 'numero_documento', 'telefono', 'ciudad', 'pais'])]
#[Hidden(['password', 'remember_token', 'google_id'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Los tipos de documento que se piden en «Mi perfil». */
    public const TIPOS_DOCUMENTO = [
        'CC' => 'Cédula de ciudadanía',
        'CE' => 'Cédula de extranjería',
        'TI' => 'Tarjeta de identidad',
        'PA' => 'Pasaporte',
        'PPT' => 'Permiso por Protección Temporal',
    ];

    /** Sus datos están completos cuando tiene nombre completo y documento (los pide «Completa tus datos»). */
    public function datosCompletos(): bool
    {
        return filled($this->nombre_completo) && filled($this->tipo_documento) && filled($this->numero_documento);
    }

    /** «Ana Pérez» → «AP», para el círculo del perfil cuando no hay foto. */
    public function iniciales(): string
    {
        $palabras = preg_split('/\s+/u', trim((string) $this->name), -1, PREG_SPLIT_NO_EMPTY) ?: ['?'];

        return mb_strtoupper(collect($palabras)->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode(''));
    }

    /** El primer nombre, para el menú de arriba. */
    public function primerNombre(): string
    {
        return (string) str(trim((string) $this->name))->before(' ');
    }

    /**
     * Un administrador siempre ve el curso; el resto, solo si se le dio acceso.
     */
    public function puedeVerCurso(): bool
    {
        return $this->es_admin || $this->tiene_acceso;
    }

    public function usaGoogle(): bool
    {
        return filled($this->google_id);
    }

    /**
     * Saca a la persona de todos los dispositivos donde tenga la sesión abierta (menos del
     * actual, si es ella misma quien cambia su contraseña) y anula su «recordarme».
     */
    public function cerrarSesiones(): void
    {
        $this->setRememberToken(Str::random(60));
        $this->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $this->getKey())
                ->where('id', '!=', session()->getId())
                ->delete();
        }
    }

    /** @return HasMany<Progreso, $this> */
    public function progresos(): HasMany
    {
        return $this->hasMany(Progreso::class);
    }

    /**
     * Cuenta un inicio de sesión (con contraseña o al volver con «recordarme»).
     * Va directo a la tabla para no tocar updated_at, que es la fecha del último cambio de la cuenta.
     */
    public function registrarLogin(): void
    {
        $ahora = now();

        static::whereKey($this->getKey())->toBase()->update([
            'ultimo_login_at' => $ahora,
            'logins' => DB::raw('logins + 1'),
        ]);

        $this->forceFill(['ultimo_login_at' => $ahora, 'logins' => ($this->logins ?? 0) + 1])->syncOriginal();
    }

    /**
     * Apunta que la persona anda por la plataforma. Como mucho una escritura cada cinco minutos,
     * aunque el reproductor haga peticiones sin parar.
     */
    public function registrarVisita(): void
    {
        if ($this->ultima_visita_at?->gt(now()->subMinutes(5))) {
            return;
        }

        $ahora = now();
        static::whereKey($this->getKey())->toBase()->update(['ultima_visita_at' => $ahora]);
        $this->forceFill(['ultima_visita_at' => $ahora])->syncOriginal();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tiene_acceso' => 'boolean',
            'es_admin' => 'boolean',
            'ultima_visita_at' => 'datetime',
            'ultimo_login_at' => 'datetime',
            'logins' => 'integer',
        ];
    }
}
