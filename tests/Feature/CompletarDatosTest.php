<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as UsuarioGoogle;
use Mockery;
use Tests\TestCase;

/**
 * «Completa tus datos»: cada vez que alguien inicia sesión sin su nombre completo y documento,
 * se le piden antes de seguir. Puede saltarlo, y se le vuelven a pedir en el siguiente inicio.
 */
class CompletarDatosTest extends TestCase
{
    use RefreshDatabase;

    private function entrar(string $email = 'ana@ejemplo.com'): void
    {
        $this->post('/login', ['email' => $email, 'password' => 'password'])->assertRedirect('/curso');
    }

    public function test_al_iniciar_sesion_sin_sus_datos_se_los_pide(): void
    {
        User::factory()->conAcceso()->create(['email' => 'ana@ejemplo.com', 'name' => 'Ana Pérez']);
        $this->entrar();

        $this->get('/curso')->assertRedirect('/completa-tus-datos');
        $this->get('/completa-tus-datos')->assertOk()
            ->assertSee('Completa tus datos')
            ->assertSee('Ahora no')
            ->assertSee('value="Ana Pérez"', false)
            ->assertDontSee('certificado');

        // Las demás páginas también lo llevan ahí mientras no guarde ni salte...
        $this->get('/mis-cursos')->assertRedirect('/completa-tus-datos');
        // ...menos las que no deben cortarse: el perfil, los videos, la venta y salir.
        $this->get('/perfil')->assertOk();
        $this->get('/')->assertOk();
    }

    public function test_puede_saltarlo_y_se_lo_vuelve_a_pedir_al_siguiente_inicio(): void
    {
        User::factory()->conAcceso()->create(['email' => 'ana@ejemplo.com']);
        $this->entrar();
        $this->get('/mis-cursos');

        // «Ahora no» lo deja seguir a donde iba, y no se lo vuelve a pedir en esta sesión.
        $this->post('/completa-tus-datos/saltar')->assertRedirect('/mis-cursos');
        $this->get('/curso')->assertOk();
        $this->get('/mis-cursos')->assertOk();

        // Sale y vuelve a entrar: otra vez.
        $this->post('/logout');
        $this->entrar();
        $this->get('/curso')->assertRedirect('/completa-tus-datos');
    }

    public function test_al_guardarlos_sigue_y_no_se_los_vuelve_a_pedir(): void
    {
        $ana = User::factory()->conAcceso()->create(['email' => 'ana@ejemplo.com']);
        $this->entrar();
        $this->get('/curso');

        $this->put('/completa-tus-datos', [
            'nombre_completo' => 'Ana María Pérez Gómez',
            'tipo_documento' => 'CC',
            'numero_documento' => '1.023.456.789',
            'telefono' => '3001234567',
            'ciudad' => 'Girardot',
            'pais' => 'Colombia',
        ])->assertRedirect('/curso')->assertSessionHas('ok', 'Gracias, tus datos quedaron guardados.');

        $ana->refresh();
        $this->assertTrue($ana->datosCompletos());
        $this->assertSame('1023456789', $ana->numero_documento);
        $this->get('/curso')->assertOk();

        // En el siguiente inicio ya no se los pide.
        $this->post('/logout');
        $this->entrar();
        $this->get('/curso')->assertOk();
    }

    public function test_para_guardar_pide_el_nombre_completo_y_el_documento(): void
    {
        $ana = User::factory()->create(['email' => 'ana@ejemplo.com']);
        $this->entrar();

        $this->from('/completa-tus-datos')->put('/completa-tus-datos', ['nombre_completo' => '', 'tipo_documento' => '', 'numero_documento' => ''])
            ->assertRedirect('/completa-tus-datos')
            ->assertSessionHasErrors([
                'nombre_completo' => 'Escribe tu nombre completo.',
                'tipo_documento' => 'Elige el tipo de documento.',
                'numero_documento' => 'Escribe el número de documento.',
            ]);

        $this->assertFalse($ana->fresh()->datosCompletos());
    }

    public function test_con_sus_datos_completos_entra_directo(): void
    {
        User::factory()->conAcceso()->conDatos()->create(['email' => 'ana@ejemplo.com']);
        $this->entrar();

        $this->get('/curso')->assertOk();
        // Y si abre la página a mano, lo manda al curso.
        $this->get('/completa-tus-datos')->assertRedirect('/curso');
    }

    public function test_tambien_se_los_pide_al_entrar_con_google(): void
    {
        config(['services.google.client_id' => 'id-de-prueba', 'services.google.client_secret' => 'secreto-de-prueba']);
        $usuario = (new UsuarioGoogle)
            ->setRaw(['sub' => 'g-1', 'email' => 'ana@gmail.com', 'email_verified' => true])
            ->map(['id' => 'g-1', 'name' => 'Ana Pérez', 'email' => 'ana@gmail.com']);
        $proveedor = Mockery::mock();
        $proveedor->shouldReceive('redirectUrl')->andReturnSelf();
        $proveedor->shouldReceive('user')->andReturn($usuario);
        Socialite::shouldReceive('driver')->with('google')->andReturn($proveedor);

        $this->get('/api/auth/google/callback')->assertRedirect('/curso');
        $this->get('/curso')->assertRedirect('/completa-tus-datos');
    }

    public function test_al_volver_con_recordarme_tambien_se_los_pide(): void
    {
        $ana = User::factory()->create();

        // Lo que hace el guard al reconocer la cookie de «recordarme»: dispara el inicio de sesión.
        $this->get('/');
        Auth::login($ana);

        $this->get('/curso')->assertRedirect('/completa-tus-datos');
    }
}
