<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'tiene_acceso' => false,
            'es_admin' => false,
        ];
    }

    /**
     * Alguien a quien el administrador ya le dio acceso al curso.
     */
    public function conAcceso(): static
    {
        return $this->state(fn (array $attributes) => ['tiene_acceso' => true]);
    }

    /**
     * Con sus datos personales completos (no se le pide «Completa tus datos» al entrar).
     */
    public function conDatos(): static
    {
        return $this->state(fn (array $attributes) => [
            'nombre_completo' => $attributes['name'] ?? 'Ana Pérez',
            'tipo_documento' => 'CC',
            'numero_documento' => (string) fake()->unique()->numberBetween(10000000, 1999999999),
        ]);
    }

    /**
     * Un administrador: entra al panel y ve el curso.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => ['es_admin' => true, 'tiene_acceso' => true]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
