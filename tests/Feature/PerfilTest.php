<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as UsuarioGoogle;
use Mockery;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'name' => 'Ana',
            'telefono' => '+57 300 123 4567',
            'nombre_completo' => 'Ana María Pérez Gómez',
            'tipo_documento' => 'CC',
            'numero_documento' => '1.023.456.789',
            'ciudad' => 'Girardot',
            'pais' => 'Colombia',
        ], $cambios);
    }

    public function test_sin_sesion_el_perfil_manda_al_login(): void
    {
        $this->get('/perfil')->assertRedirect('/login');
        $this->put('/perfil', $this->datos())->assertRedirect('/login');
    }

    public function test_ve_su_perfil_con_el_nombre_propuesto_para_el_certificado(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Ana Pérez']));

        $this->get('/perfil')->assertOk()
            ->assertSee('Datos personales')
            ->assertDontSee('certificado')
            ->assertSee('Faltan tu nombre completo y tu documento')
            ->assertSee('value="Ana Pérez"', false);
    }

    public function test_guarda_sus_datos_y_los_del_certificado(): void
    {
        $ana = User::factory()->create(['email' => 'ana@ejemplo.com']);

        $this->actingAs($ana)->put('/perfil', $this->datos(['email' => 'otro@ejemplo.com', 'es_admin' => '1', 'tiene_acceso' => '1']))
            ->assertRedirect('/perfil')
            ->assertSessionHas('ok');

        $ana->refresh();
        $this->assertSame('Ana', $ana->name);
        $this->assertSame('Ana María Pérez Gómez', $ana->nombre_completo);
        $this->assertSame('CC', $ana->tipo_documento);
        // Sin puntos ni espacios
        $this->assertSame('1023456789', $ana->numero_documento);
        $this->assertSame('+57 300 123 4567', $ana->telefono);
        $this->assertTrue($ana->datosCompletos());
        // Lo que no se edita aquí no cambia aunque venga en el formulario
        $this->assertSame('ana@ejemplo.com', $ana->email);
        $this->assertFalse($ana->es_admin);
        $this->assertFalse($ana->tiene_acceso);

        $this->get('/perfil')->assertSee('Tus datos están completos');
    }

    public function test_valida_el_documento_y_el_telefono(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from('/perfil')->put('/perfil', $this->datos(['tipo_documento' => 'XX']))
            ->assertSessionHasErrors('tipo_documento');
        $this->from('/perfil')->put('/perfil', $this->datos(['tipo_documento' => '']))
            ->assertSessionHasErrors(['tipo_documento' => 'Elige el tipo de documento.']);
        $this->from('/perfil')->put('/perfil', $this->datos(['numero_documento' => '<script>']))
            ->assertSessionHasErrors('numero_documento');
        $this->from('/perfil')->put('/perfil', $this->datos(['telefono' => 'llámame']))
            ->assertSessionHasErrors('telefono');
        $this->from('/perfil')->put('/perfil', $this->datos(['name' => '']))
            ->assertSessionHasErrors('name');

        // Los datos del certificado son opcionales: se puede guardar solo el nombre
        $this->put('/perfil', ['name' => 'Ana'])->assertSessionHasNoErrors();
    }

    public function test_cambiar_la_contrasena_pide_la_actual(): void
    {
        $ana = User::factory()->create(['password' => 'clave-vieja-1']);
        $this->actingAs($ana);

        $this->from('/perfil')->put('/perfil/clave', [
            'clave_actual' => 'no-es-esta',
            'password' => 'clave-nueva-1',
            'password_confirmation' => 'clave-nueva-1',
        ])->assertSessionHasErrors(['clave_actual' => 'La contraseña actual no es correcta.']);
        $this->assertTrue(Hash::check('clave-vieja-1', $ana->fresh()->password));

        $this->put('/perfil/clave', [
            'clave_actual' => 'clave-vieja-1',
            'password' => 'clave-nueva-1',
            'password_confirmation' => 'clave-nueva-1',
        ])->assertRedirect('/perfil')->assertSessionHas('ok-clave');
        $this->assertTrue(Hash::check('clave-nueva-1', $ana->fresh()->password));
    }

    public function test_quien_entra_con_google_puede_crear_una_contrasena(): void
    {
        $ana = User::factory()->create(['google_id' => 'g-1', 'password' => null]);
        $this->actingAs($ana);

        $this->get('/perfil')->assertSee('Crear una contraseña')->assertDontSee('Contraseña actual');
        $this->put('/perfil/clave', ['password' => 'clave-nueva-1', 'password_confirmation' => 'clave-nueva-1'])
            ->assertRedirect('/perfil');

        $this->assertTrue(Hash::check('clave-nueva-1', $ana->fresh()->password));
    }

    public function test_entrar_con_google_trae_su_foto_al_menu(): void
    {
        config(['services.google.client_id' => 'id-de-prueba', 'services.google.client_secret' => 'secreto-de-prueba']);
        $foto = 'https://lh3.googleusercontent.com/a/foto-de-ana=s96-c';
        $usuario = (new UsuarioGoogle)
            ->setRaw(['sub' => 'g-1', 'email' => 'ana@gmail.com', 'email_verified' => true])
            ->map(['id' => 'g-1', 'name' => 'Ana Pérez', 'email' => 'ana@gmail.com', 'avatar' => $foto]);
        $proveedor = Mockery::mock();
        $proveedor->shouldReceive('redirectUrl')->andReturnSelf();
        $proveedor->shouldReceive('user')->andReturn($usuario);
        Socialite::shouldReceive('driver')->with('google')->andReturn($proveedor);

        $this->get('/api/auth/google/callback')->assertRedirect('/curso');

        $this->assertSame($foto, User::where('email', 'ana@gmail.com')->value('avatar'));
        $this->get('/perfil')->assertSee('src="'.$foto.'"', false);
    }

    public function test_sin_foto_el_menu_muestra_sus_iniciales(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'ana pérez']));

        $this->get('/perfil')->assertSee('<span class="avatar-letras">AP</span>', false)
            ->assertSee('Mi perfil')
            ->assertSee('id="tema"', false);
    }

    public function test_el_administrador_ve_los_datos_del_certificado_en_la_ficha(): void
    {
        $ana = User::factory()->create($this->datos(['numero_documento' => '1023456789']));
        $sinDatos = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->get("/admin/usuarios/{$ana->id}")
            ->assertSee('Ana María Pérez Gómez')
            ->assertSee('Cédula de ciudadanía 1023456789')
            ->assertSee('Girardot, Colombia');

        $this->get("/admin/usuarios/{$sinDatos->id}")->assertSee('Incompletos');
    }

    public function test_mis_cursos_muestra_el_curso_con_su_avance_y_donde_seguir(): void
    {
        $this->get('/mis-cursos')->assertRedirect('/login');

        $ana = User::factory()->conAcceso()->create();
        $ana->progresos()->create(['video' => '01', 'segundos' => 44, 'visto_at' => now()->subMinute()]);
        $this->actingAs($ana);

        $this->get('/mis-cursos')->assertOk()
            ->assertSee('Mis cursos')
            ->assertSee('Growth Partner Inmobiliario')
            ->assertSee('Acceso completo')
            ->assertSee('1 de 26 videos vistos')
            // Terminó el 01: sigue en el 02
            ->assertSee('Video 02 · Qué necesitas para tomar este curso')
            ->assertSee('href="'.route('curso').'#video-02"', false)
            ->assertSee('Continuar el curso');

        // El menú del perfil lleva aquí.
        $this->get('/perfil')->assertSee('href="'.route('mis-cursos').'"', false);
    }

    public function test_mis_cursos_sin_acceso_dice_que_solo_tiene_la_muestra(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/mis-cursos')->assertOk()
            ->assertSee('Solo la clase de muestra')
            ->assertSee('Solicita el acceso completo')
            ->assertSee('Empezar el curso');
    }

    public function test_con_acceso_el_curso_recuerda_llenar_los_datos_del_certificado(): void
    {
        $ana = User::factory()->conAcceso()->create();
        $this->actingAs($ana)->get('/curso')->assertSee('Completa tus datos')
            ->assertSee('Escribe tu nombre completo y tu documento, y revisa que estén correctos.')
            ->assertDontSee('certificado');

        $ana->update($this->datos(['numero_documento' => '1023456789']));
        $this->actingAs($ana->fresh())->get('/curso')->assertDontSee('<strong>Completa tus datos</strong>', false);
    }
}
