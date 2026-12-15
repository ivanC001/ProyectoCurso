<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as UsuarioGoogle;
use Mockery;
use Tests\TestCase;

class RegistroTest extends TestCase
{
    use RefreshDatabase;

    private function datosRegistro(array $cambios = []): array
    {
        return array_merge([
            'name' => 'Ana Pérez',
            'email' => 'Ana@Ejemplo.com',
            'password' => 'clave-segura-1',
            'password_confirmation' => 'clave-segura-1',
        ], $cambios);
    }

    // --- Registro con correo ---------------------------------------------------------------

    public function test_registrarse_crea_la_cuenta_sin_acceso_y_sin_pedir_confirmar_el_correo(): void
    {
        Notification::fake();

        $this->post('/registro', $this->datosRegistro())
            ->assertRedirect('/curso')
            ->assertSessionHas('ok', 'Listo, tu cuenta quedó creada.');

        $ana = User::where('email', 'ana@ejemplo.com')->firstOrFail();
        $this->assertAuthenticatedAs($ana);
        $this->assertFalse($ana->tiene_acceso);
        $this->assertFalse($ana->es_admin);
        $this->assertTrue(Hash::check('clave-segura-1', $ana->password));
        // Ningún correo: ni enlace ni código que confirmar.
        Notification::assertNothingSent();

        // Lo primero que ve: «Completa tus datos», con el aviso de la cuenta creada. Puede saltarlo.
        $this->get('/curso')->assertRedirect('/completa-tus-datos');
        $this->get('/completa-tus-datos')->assertOk()
            ->assertSee('Listo, tu cuenta quedó creada.')
            ->assertSee('Completa tus datos');
        $this->post('/completa-tus-datos/saltar')->assertRedirect('/curso');

        // Y luego el curso con el primer video, el resto con candado y el aviso para pedir acceso.
        $this->get('/curso')->assertOk()
            ->assertSee('Solicita al administrador el acceso al curso completo');
    }

    public function test_el_registro_no_deja_colarse_como_administrador(): void
    {
        Notification::fake();

        $this->post('/registro', $this->datosRegistro(['es_admin' => '1', 'tiene_acceso' => '1']));

        $ana = User::where('email', 'ana@ejemplo.com')->firstOrFail();
        $this->assertFalse($ana->es_admin);
        $this->assertFalse($ana->tiene_acceso);
    }

    public function test_el_registro_valida_los_datos(): void
    {
        User::factory()->create(['email' => 'ana@ejemplo.com']);

        $this->from('/registro')->post('/registro', $this->datosRegistro([
            'email' => 'ANA@ejemplo.com',
            'password' => 'corta',
            'password_confirmation' => 'otra',
        ]))->assertSessionHasErrors(['email' => 'Ya hay una cuenta con ese correo.', 'password']);

        $this->post('/registro', $this->datosRegistro(['email' => 'esto-no-es-un-correo']))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::count());
    }

    public function test_demasiados_intentos_de_registro_vuelven_al_formulario_con_un_aviso(): void
    {
        $malos = $this->datosRegistro(['password_confirmation' => 'no-coincide']);

        for ($i = 0; $i < 10; $i++) {
            $this->from('/registro')->post('/registro', $malos)->assertRedirect('/registro');
        }

        // El undécimo no saca la página de error: vuelve al formulario, con lo escrito y el aviso
        $this->from('/registro')->post('/registro', $this->datosRegistro())
            ->assertRedirect('/registro')
            ->assertSessionHasErrors(['email'])
            ->assertSessionHasInput('name', 'Ana Pérez')
            ->assertSessionMissing('_old_input.password');
        $this->assertStringContainsString('Demasiados intentos seguidos', session('errors')->first('email'));
        $this->assertSame(0, User::count());

        // Pasado el minuto, se puede otra vez
        $this->travel(61)->seconds();
        $this->post('/registro', $this->datosRegistro())->assertRedirect('/curso');
    }

    public function test_el_formulario_no_se_envia_dos_veces(): void
    {
        $this->get('/registro')->assertSee('data-enviando="Creando tu cuenta…"', false);
    }

    public function test_el_limite_de_intentos_se_explica_en_espanol(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/recuperar', ['email' => 'nadie@ejemplo.com']);
        }

        $this->post('/recuperar', ['email' => 'nadie@ejemplo.com'])
            ->assertStatus(429)
            ->assertSee('Demasiados intentos seguidos')
            ->assertDontSee('Too Many Requests');
    }

    public function test_con_acceso_entra_al_curso_sin_haber_confirmado_el_correo(): void
    {
        $ana = User::factory()->unverified()->conAcceso()->conDatos()->create(['email' => 'ana@ejemplo.com']);

        $this->post('/login', ['email' => 'ana@ejemplo.com', 'password' => 'password'])->assertRedirect('/curso');
        $this->get('/curso')->assertOk();
        // Las direcciones de la confirmación ya no existen
        $this->get('/email/verificar')->assertNotFound();
    }

    // --- Recuperar contraseña -------------------------------------------------------------

    public function test_recuperar_la_contrasena_con_el_enlace_del_correo(): void
    {
        Notification::fake();
        $ana = User::factory()->unverified()->create(['email' => 'ana@ejemplo.com']);

        $this->post('/recuperar', ['email' => 'Ana@Ejemplo.com'])->assertSessionHas('ok');

        $token = null;
        Notification::assertSentTo($ana, ResetPassword::class, function (ResetPassword $aviso) use (&$token) {
            $token = $aviso->token;

            return true;
        });

        $this->post('/recuperar/nueva', [
            'token' => $token,
            'email' => 'ana@ejemplo.com',
            'password' => 'clave-nueva-123',
            'password_confirmation' => 'clave-nueva-123',
        ])->assertRedirect('/login');

        $ana->refresh();
        $this->assertTrue(Hash::check('clave-nueva-123', $ana->password));
        // Abrió un enlace que llegó a su correo: queda confirmado.
        $this->assertTrue($ana->hasVerifiedEmail());
    }

    public function test_pedir_el_enlace_no_revela_si_el_correo_tiene_cuenta(): void
    {
        Notification::fake();

        $this->post('/recuperar', ['email' => 'nadie@ejemplo.com'])
            ->assertSessionHas('ok')
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_un_token_falso_no_cambia_la_contrasena(): void
    {
        $ana = User::factory()->create(['email' => 'ana@ejemplo.com']);

        $this->post('/recuperar/nueva', [
            'token' => 'inventado',
            'email' => 'ana@ejemplo.com',
            'password' => 'clave-nueva-123',
            'password_confirmation' => 'clave-nueva-123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $ana->fresh()->password));
    }

    // --- Google ---------------------------------------------------------------------------

    private function activarGoogle(): void
    {
        config(['services.google.client_id' => 'id-de-prueba', 'services.google.client_secret' => 'secreto-de-prueba']);
    }

    private function googleDevuelve(string $id, string $email, bool $verificado = true, string $nombre = 'Ana Pérez'): void
    {
        $usuario = (new UsuarioGoogle)
            ->setRaw(['sub' => $id, 'email' => $email, 'email_verified' => $verificado])
            ->map(['id' => $id, 'name' => $nombre, 'email' => $email]);

        $proveedor = Mockery::mock();
        $proveedor->shouldReceive('redirectUrl')->andReturnSelf();
        $proveedor->shouldReceive('user')->andReturn($usuario);
        Socialite::shouldReceive('driver')->with('google')->andReturn($proveedor);
    }

    public function test_sin_credenciales_google_no_aparece_ni_responde(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get('/login')->assertDontSee('Continuar con Google');
        $this->get('/api/auth/google')->assertNotFound();
    }

    public function test_la_direccion_de_vuelta_de_google_es_la_de_app_url(): void
    {
        $this->activarGoogle();

        foreach (['http://localhost:8000', 'https://blockersgroup.com'] as $appUrl) {
            config(['app.url' => $appUrl]);

            $destino = $this->get("{$appUrl}/api/auth/google")->assertRedirect()->headers->get('Location');
            parse_str((string) parse_url($destino, PHP_URL_QUERY), $parametros);

            $this->assertStringStartsWith('https://accounts.google.com/', $destino);
            $this->assertSame("{$appUrl}/api/auth/google/callback", $parametros['redirect_uri']);
        }
    }

    public function test_abierto_con_otra_direccion_pasa_primero_a_la_de_app_url(): void
    {
        $this->activarGoogle();
        config(['app.url' => 'http://localhost:8000']);

        // 127.0.0.1 no está en Google Cloud Console: antes de ir a Google se pasa a localhost
        $this->get('http://127.0.0.1:8000/api/auth/google')
            ->assertRedirect('http://localhost:8000/api/auth/google');

        // Detrás de un proxy el servidor puede ver http aunque APP_URL sea https: mismo host, no rebota
        config(['app.url' => 'https://blockersgroup.com']);
        $destino = $this->get('http://blockersgroup.com/api/auth/google')->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/', $destino);
    }

    public function test_con_credenciales_aparece_el_boton(): void
    {
        $this->activarGoogle();

        $this->get('/login')->assertSee('Continuar con Google');
        $this->get('/registro')->assertSee('Regístrate con Google');
    }

    public function test_google_registra_una_cuenta_nueva_confirmada_y_sin_acceso(): void
    {
        $this->activarGoogle();
        $this->googleDevuelve('g-123', 'Ana@Gmail.com');

        $this->get('/api/auth/google/callback')->assertRedirect('/curso');

        $ana = User::where('email', 'ana@gmail.com')->firstOrFail();
        $this->assertAuthenticatedAs($ana);
        $this->assertSame('g-123', $ana->google_id);
        $this->assertSame('Ana Pérez', $ana->name);
        $this->assertTrue($ana->hasVerifiedEmail());
        $this->assertFalse($ana->tiene_acceso);
        $this->assertNull($ana->password);
    }

    public function test_google_entra_a_la_cuenta_que_ya_existia_con_ese_correo(): void
    {
        $this->activarGoogle();
        $ana = User::factory()->conAcceso()->create(['email' => 'ana@gmail.com']);
        $this->googleDevuelve('g-123', 'ana@gmail.com');

        $this->get('/api/auth/google/callback')->assertRedirect('/curso');

        $ana->refresh();
        $this->assertAuthenticatedAs($ana);
        $this->assertSame('g-123', $ana->google_id);
        $this->assertTrue($ana->tiene_acceso);
        // Su contraseña sigue sirviendo: el correo ya estaba confirmado.
        $this->assertTrue(Hash::check('password', $ana->password));
        $this->assertSame(1, User::count());
    }

    public function test_quien_registro_un_correo_ajeno_sin_confirmarlo_pierde_esa_puerta(): void
    {
        $this->activarGoogle();
        // Alguien registró ana@gmail.com con su propia contraseña y nunca lo confirmó...
        $cuenta = User::factory()->unverified()->create(['email' => 'ana@gmail.com']);
        // ...y después la dueña de verdad entra con Google.
        $this->googleDevuelve('g-123', 'ana@gmail.com');

        $this->get('/api/auth/google/callback')->assertRedirect('/curso');

        $cuenta->refresh();
        $this->assertNull($cuenta->password);
        $this->assertTrue($cuenta->hasVerifiedEmail());
    }

    public function test_google_sin_correo_confirmado_no_entra(): void
    {
        $this->activarGoogle();
        $this->googleDevuelve('g-123', 'ana@gmail.com', verificado: false);

        $this->get('/api/auth/google/callback')->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_una_cuenta_solo_de_google_no_entra_con_contrasena_vacia(): void
    {
        User::factory()->create(['email' => 'ana@gmail.com', 'password' => null, 'google_id' => 'g-123']);

        $this->post('/login', ['email' => 'ana@gmail.com', 'password' => ''])->assertSessionHasErrors();
        $this->post('/login', ['email' => 'ana@gmail.com', 'password' => 'cualquier-cosa'])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // --- Cuentas que no pasan por la confirmación -------------------------------------------

    public function test_las_cuentas_que_crea_el_administrador_ya_vienen_confirmadas(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/usuarios', [
            'name' => 'Carlos', 'email' => 'carlos@ejemplo.com', 'password' => 'clave-segura-1', 'tiene_acceso' => '1',
        ]);

        $this->assertTrue(User::where('email', 'carlos@ejemplo.com')->firstOrFail()->hasVerifiedEmail());
    }
}
