<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Curso;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PanelAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_solo_el_administrador_entra_al_panel(): void
    {
        $this->get('/admin/usuarios')->assertRedirect('/login');

        $this->actingAs(User::factory()->conAcceso()->create())
            ->get('/admin/usuarios')->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/usuarios')->assertOk()->assertSee('Personas');
    }

    public function test_quien_no_es_administrador_no_puede_tocar_cuentas(): void
    {
        $otro = User::factory()->create();
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->patch("/admin/usuarios/{$otro->id}/acceso")->assertForbidden();
        $this->post('/admin/usuarios', ['name' => 'X', 'email' => 'x@ejemplo.com', 'password' => 'clave-segura'])->assertForbidden();
        $this->delete("/admin/usuarios/{$otro->id}")->assertForbidden();

        $this->assertFalse($otro->fresh()->tiene_acceso);
    }

    public function test_crea_una_cuenta_con_acceso(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/usuarios', [
            'name' => 'Ana Pérez',
            'email' => 'ANA@ejemplo.com',
            'password' => 'clave-segura',
            'tiene_acceso' => '1',
            'es_admin' => '0',
        ])->assertRedirect('/admin/usuarios')->assertSessionHas('ok');

        $ana = User::where('email', 'ana@ejemplo.com')->firstOrFail();
        $this->assertTrue($ana->tiene_acceso);
        $this->assertFalse($ana->es_admin);
        $this->assertTrue(Hash::check('clave-segura', $ana->password));
    }

    public function test_no_deja_correos_repetidos_ni_contrasenas_cortas(): void
    {
        User::factory()->create(['email' => 'ana@ejemplo.com']);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/usuarios', ['name' => 'Ana', 'email' => 'Ana@ejemplo.com', 'password' => 'corta'])
            ->assertSessionHasErrors([
                'email' => 'Ya hay una cuenta con ese correo.',
                'password' => 'La contraseña debe tener al menos 8 caracteres.',
            ]);
    }

    public function test_da_y_quita_el_acceso_con_un_clic(): void
    {
        $ana = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->patch("/admin/usuarios/{$ana->id}/acceso")->assertSessionHas('ok');
        $this->assertTrue($ana->fresh()->tiene_acceso);

        $this->patch("/admin/usuarios/{$ana->id}/acceso");
        $this->assertFalse($ana->fresh()->tiene_acceso);
    }

    public function test_editar_sin_contrasena_conserva_la_anterior(): void
    {
        $ana = User::factory()->create(['name' => 'Ana']);
        $this->actingAs(User::factory()->admin()->create());

        $this->put("/admin/usuarios/{$ana->id}", [
            'name' => 'Ana María', 'email' => $ana->email, 'password' => '', 'tiene_acceso' => '1', 'es_admin' => '0',
        ])->assertRedirect('/admin/usuarios');

        $ana->refresh();
        $this->assertSame('Ana María', $ana->name);
        $this->assertTrue($ana->tiene_acceso);
        $this->assertTrue(Hash::check('password', $ana->password));
    }

    public function test_cambiar_la_contrasena_saca_a_la_persona_de_sus_sesiones(): void
    {
        $ana = User::factory()->create(['remember_token' => 'token-viejo']);
        $this->actingAs(User::factory()->admin()->create());

        $this->put("/admin/usuarios/{$ana->id}", [
            'name' => $ana->name, 'email' => $ana->email, 'password' => 'clave-nueva-1', 'tiene_acceso' => '1',
        ]);

        $ana->refresh();
        $this->assertTrue(Hash::check('clave-nueva-1', $ana->password));
        $this->assertNotSame('token-viejo', $ana->remember_token);
    }

    public function test_el_administrador_no_se_quita_su_permiso_ni_se_elimina(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->put("/admin/usuarios/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'es_admin' => '0', 'tiene_acceso' => '0',
        ]);
        $this->assertTrue($admin->fresh()->es_admin);

        $this->delete("/admin/usuarios/{$admin->id}")->assertSessionHasErrors('usuario');
        $this->assertModelExists($admin);
    }

    public function test_elimina_una_cuenta(): void
    {
        $ana = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->delete("/admin/usuarios/{$ana->id}")->assertRedirect('/admin/usuarios');
        $this->assertModelMissing($ana);
    }

    public function test_busca_por_nombre_o_correo(): void
    {
        User::factory()->create(['name' => 'Ana Pérez', 'email' => 'ana@ejemplo.com']);
        User::factory()->create(['name' => 'Carlos Ruiz', 'email' => 'carlos@ejemplo.com']);
        $this->actingAs(User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@ejemplo.com']));

        $this->get('/admin/usuarios?buscar=carlos')
            ->assertSee('Carlos Ruiz')
            ->assertDontSee('Ana Pérez');
    }

    public function test_la_ficha_muestra_el_avance_video_por_video(): void
    {
        $ana = User::factory()->conAcceso()->create(['name' => 'Ana Pérez']);
        $this->travel(-2)->hours();
        $ana->progresos()->create(['video' => '01', 'segundos' => 44, 'visto_at' => now()]);
        $vistoEl = now()->format('d/m/Y');
        $this->travelBack();
        $ana->progresos()->create(['video' => '04', 'segundos' => 20]);
        // Un video que ya no está en config/curso.php no cuenta
        $ana->progresos()->create(['video' => '99', 'segundos' => 10, 'visto_at' => now()]);

        $this->actingAs(User::factory()->admin()->create());
        $total = Curso::total();

        $this->get("/admin/usuarios/{$ana->id}")
            ->assertOk()
            ->assertSee('Ana Pérez')
            ->assertSee("1 de {$total} videos terminados")
            ->assertSee("Visto el {$vistoEl}")
            ->assertSee('Va en 0:20')
            ->assertSee('Sin empezar')
            ->assertSeeInOrder(['Lo último que vio', 'Video 04 · Altos de Kamala 1', 'iba en 0:20 de 0:36'])
            ->assertSee('Módulo 1 · Bienvenida')
            ->assertDontSee('Video 99');
    }

    public function test_la_ficha_de_quien_nunca_entro(): void
    {
        $nuevo = User::factory()->unverified()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->get("/admin/usuarios/{$nuevo->id}")
            ->assertOk()
            ->assertSee('Nunca')
            ->assertSee('Aún no ha entrado a la plataforma.')
            ->assertSee('Sin acceso')
            ->assertDontSee('Lo último que vio');
    }

    public function test_desde_la_ficha_se_da_acceso_y_vuelve_a_la_ficha(): void
    {
        $ana = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->from("/admin/usuarios/{$ana->id}")
            ->patch("/admin/usuarios/{$ana->id}/acceso")
            ->assertRedirect("/admin/usuarios/{$ana->id}");

        $this->assertTrue($ana->fresh()->tiene_acceso);
    }

    public function test_solo_el_administrador_ve_las_fichas(): void
    {
        $ana = User::factory()->create();

        $this->get("/admin/usuarios/{$ana->id}")->assertRedirect('/login');
        $this->actingAs(User::factory()->conAcceso()->create())
            ->get("/admin/usuarios/{$ana->id}")->assertForbidden();
    }

    public function test_la_lista_enlaza_a_la_ficha_y_muestra_el_avance(): void
    {
        $ana = User::factory()->conAcceso()->create(['name' => 'Ana Pérez']);
        $ana->progresos()->create(['video' => '01', 'segundos' => 44, 'visto_at' => now()]);
        $ana->progresos()->create(['video' => '02', 'segundos' => 10]);
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/usuarios')
            ->assertSee(route('admin.usuarios.show', $ana))
            ->assertSee('1 de '.Curso::total().' videos');
    }

    public function test_el_comando_crea_el_primer_administrador(): void
    {
        $this->artisan('curso:admin')
            ->expectsQuestion('Correo del administrador', 'Jefe@Ejemplo.com')
            ->expectsQuestion('Nombre', 'Jefe')
            ->expectsQuestion('Contraseña (mínimo 8 caracteres)', 'clave-segura-1')
            ->assertSuccessful();

        $jefe = User::where('email', 'jefe@ejemplo.com')->firstOrFail();
        $this->assertTrue($jefe->es_admin);
        $this->assertTrue(Hash::check('clave-segura-1', $jefe->password));
    }

    public function test_el_seeder_carga_el_administrador_del_env(): void
    {
        config(['curso.admin' => ['nombre' => 'Blockers', 'email' => 'Jefe@Ejemplo.com', 'password' => 'clave-del-env']]);

        $this->seed();

        $jefe = User::where('email', 'jefe@ejemplo.com')->firstOrFail();
        $this->assertTrue($jefe->es_admin);
        $this->assertTrue(Hash::check('clave-del-env', $jefe->password));
    }

    public function test_el_seeder_no_pisa_una_contrasena_cambiada_desde_el_panel(): void
    {
        User::factory()->create(['email' => 'jefe@ejemplo.com', 'password' => 'la-que-puso-en-el-panel']);
        config(['curso.admin' => ['nombre' => 'Blockers', 'email' => 'jefe@ejemplo.com', 'password' => 'clave-del-env']]);

        $this->seed();

        $jefe = User::where('email', 'jefe@ejemplo.com')->firstOrFail();
        $this->assertTrue($jefe->es_admin);
        $this->assertTrue(Hash::check('la-que-puso-en-el-panel', $jefe->password));
        $this->assertSame(1, User::count());
    }

    public function test_sin_datos_en_el_env_el_seeder_no_crea_nadie(): void
    {
        config(['curso.admin' => ['nombre' => 'Administrador', 'email' => null, 'password' => null]]);

        $this->seed();

        $this->assertSame(0, User::count());
    }

    public function test_el_comando_hace_administradora_a_una_cuenta_que_ya_existe(): void
    {
        $ana = User::factory()->create(['name' => 'Ana', 'email' => 'ana@ejemplo.com']);

        $this->artisan('curso:admin')
            ->expectsQuestion('Correo del administrador', 'ana@ejemplo.com')
            ->expectsConfirmation('Ya existe la cuenta de Ana. ¿Darle permiso de administrador?', 'yes')
            ->assertSuccessful();

        $this->assertTrue($ana->fresh()->es_admin);
    }
}
