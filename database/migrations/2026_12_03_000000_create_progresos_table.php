<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * El seguimiento que ve el administrador en el panel: hasta dónde llegó cada persona en cada
 * video, cuándo pasó por la plataforma por última vez y cuántas veces inició sesión.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progresos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // El número del video tal como está en config/curso.php («01», «16B»…)
            $table->string('video', 8);
            // Hasta qué segundo llegó; nunca baja aunque vuelva a ver el principio
            $table->unsignedInteger('segundos')->default(0);
            // Cuándo lo terminó (llegó al 90 %); vacío si aún no
            $table->timestamp('visto_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'video']);
        });

        Schema::table('users', function (Blueprint $table) {
            // Última vez que abrió cualquier página con la sesión iniciada
            $table->timestamp('ultima_visita_at')->nullable()->after('es_admin');
            $table->timestamp('ultimo_login_at')->nullable()->after('ultima_visita_at');
            $table->unsignedInteger('logins')->default(0)->after('ultimo_login_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ultima_visita_at', 'ultimo_login_at', 'logins']);
        });

        Schema::dropIfExists('progresos');
    }
};
