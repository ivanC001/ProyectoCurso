<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Registro abierto: cada persona puede crear su cuenta con correo y contraseña o con Google.
 * Quien entra con Google no tiene contraseña.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // El identificador de la cuenta de Google, si la persona la vinculó
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('password')->nullable()->change();
        });

        // Las cuentas que ya existían las creó el administrador (o el seeder): su correo se da
        // por bueno, y al vincular Google conservan su contraseña.
        DB::table('users')->whereNull('email_verified_at')->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn('google_id');
        });
        // La contraseña se deja opcional: volver a exigirla fallaría con las cuentas de Google.
    }
};
