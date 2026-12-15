<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * El perfil de cada persona: la foto de su cuenta de Google y los datos que hacen falta para
 * emitir su certificado cuando termine el curso. Todo opcional: se llena desde «Mi perfil».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // La dirección de la foto de Google (se actualiza cada vez que entra con Google)
            $table->string('avatar', 2048)->nullable()->after('google_id');
            // Tal como debe salir en el certificado
            $table->string('nombre_completo')->nullable()->after('avatar');
            // CC, CE, TI, PA o PPT (ver User::TIPOS_DOCUMENTO)
            $table->string('tipo_documento', 10)->nullable()->after('nombre_completo');
            $table->string('numero_documento', 30)->nullable()->after('tipo_documento');
            $table->string('telefono', 30)->nullable()->after('numero_documento');
            $table->string('ciudad', 100)->nullable()->after('telefono');
            $table->string('pais', 100)->nullable()->after('ciudad');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar', 'nombre_completo', 'tipo_documento', 'numero_documento', 'telefono', 'ciudad', 'pais']);
        });
    }
};
