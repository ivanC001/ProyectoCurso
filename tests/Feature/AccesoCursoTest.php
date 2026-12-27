<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AccesoCursoTest extends TestCase
{
    use RefreshDatabase;

    private string $carpeta;

    protected function setUp(): void
    {
        parent::setUp();

        // Un video de mentira en una carpeta temporal, con la misma ruta que el primero del curso.
        $this->carpeta = sys_get_temp_dir().DIRECTORY_SEPARATOR.'curso-test-'.uniqid();
        File::ensureDirectoryExists($this->carpeta.'/Modulo 1 - Bienvenida');
        File::put($this->carpeta.'/Modulo 1 - Bienvenida/Video 01 - Bienvenido, así funciona este curso.mp4', str_repeat('x', 1000));
        // Y el de presentación del curso, que es el de muestra (curso.libres).
        File::put($this->carpeta.'/Modulo 1 - Bienvenida/Video M1 - Bienvenido a Growth Partner Inmobiliario.mp4', str_repeat('x', 1000));
        config(['curso.ruta' => $this->carpeta]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->carpeta);

        parent::tearDown();
    }

    public function test_la_pagina_de_venta_es_publica(): void
    {
        $this->get('/')->assertOk()->assertSee('Growth Partner')->assertSee('>Inicia sesión</a>', false);
    }

    public function test_con_sesion_la_venta_lleva_al_curso(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create())
            ->get('/')->assertOk()
            ->assertSee('>Ir al curso</a>', false)
            ->assertDontSee('>Inicia sesión</a>', false);
    }

    public function test_la_venta_tiene_el_video_nuevo_primero_y_el_curso_es_gratis(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // El nivel 1 (el que desbloquea el resto) es el video nuevo, vertical.
        $this->assertMatchesRegularExpression('/<video id="v1" src="[^"]*video-principal\.mp4"/', $html);
        // El de Nicolás pasó al nivel 2.
        $nivel2 = substr($html, strpos($html, 'id="nivel2"'), 4000);
        $this->assertStringContainsString('video-inicial.mp4', $nivel2);

        // Ya no hay precio: es gratis.
        $this->assertStringContainsString('El curso es totalmente gratis', $html);
        foreach (['$3.000.000', '$2.000.000', 'US$900'] as $precio) {
            $this->assertStringNotContainsString($precio, $html);
        }
    }

    public function test_debajo_del_precio_se_puede_crear_la_cuenta_o_iniciar_sesion(): void
    {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        $this->get('/')->assertOk()
            ->assertSee('Crea tu cuenta gratis y mira la primera clase del curso')
            ->assertSee('href="'.route('registro').'">Regístrate con tus datos</a>', false)
            ->assertSee('¿Ya tienes cuenta? <a href="'.route('login').'">Inicia sesión</a>', false)
            ->assertDontSee('Regístrate con Google');

        // Con las credenciales de Google en el .env aparece también su botón.
        config(['services.google.client_id' => 'id-de-prueba', 'services.google.client_secret' => 'secreto-de-prueba']);
        $this->get('/')->assertSee('Regístrate con Google')->assertSee('href="'.route('google').'"', false);

        // Y la etiqueta flotante «Regístrate ahora», que lleva al registro.
        $this->get('/')->assertSee('class="registro-float" href="'.route('registro').'"', false)
            ->assertSee('Regístrate ahora');

        // Con la sesión iniciada, en su lugar, el botón para ir al curso, y sin etiqueta flotante.
        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('Ya tienes tu cuenta')
            ->assertDontSee('Crea tu cuenta gratis')
            ->assertDontSee('class="registro-float"', false);
    }

    public function test_la_direccion_antigua_de_la_venta_lleva_a_la_portada(): void
    {
        $this->get('/web')->assertStatus(301)->assertRedirect('/');
    }

    public function test_con_sesion_abierta_el_login_lleva_al_curso(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->get('/login')->assertRedirect('/curso');
    }

    public function test_sin_sesion_el_curso_y_los_videos_mandan_al_login(): void
    {
        $this->get('/curso')->assertRedirect('/login');
        $this->get('/video/01')->assertRedirect('/login');
    }

    public function test_entra_con_su_correo_y_contrasena(): void
    {
        $usuario = User::factory()->conAcceso()->create(['email' => 'ana@ejemplo.com']);

        $this->post('/login', ['email' => ' Ana@Ejemplo.com ', 'password' => 'password'])
            ->assertRedirect('/curso');

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_contrasena_equivocada_no_entra(): void
    {
        User::factory()->create(['email' => 'ana@ejemplo.com']);

        $this->from('/login')->post('/login', ['email' => 'ana@ejemplo.com', 'password' => 'otra-cosa'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'El correo o la contraseña no son correctos.']);

        $this->assertGuest();
    }

    public function test_tras_cinco_intentos_fallidos_hay_que_esperar(): void
    {
        User::factory()->create(['email' => 'ana@ejemplo.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'ana@ejemplo.com', 'password' => 'mal']);
        }

        // Ni siquiera la contraseña buena entra hasta que pase el minuto.
        $this->post('/login', ['email' => 'ana@ejemplo.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sin_acceso_ve_el_primer_video_y_el_resto_bloqueado(): void
    {
        $this->actingAs(User::factory()->create());

        $respuesta = $this->get('/curso')->assertOk()
            ->assertSee('Contenido del curso')
            ->assertSee('Solicita al administrador el acceso al curso completo')
            ->assertSee('Este video es parte del curso completo');

        // En la lista van todos (33), pero solo el primero, la presentación del curso, trae la dirección del video.
        $videos = collect($respuesta->viewData('modulos'))->pluck('videos')->flatten(1);
        $this->assertCount(33, $videos);
        $this->assertSame('M1', $videos->first()['id']);
        $this->assertSame(['M1'], $videos->where('bloqueado', false)->pluck('id')->all());
        $this->assertNull($videos->firstWhere('id', '02')['src']);

        $this->get('/video/M1')->assertOk();
        $this->post('/progreso/M1', ['segundos' => 10])->assertNoContent();

        // El resto no se entrega aunque se pida a mano.
        $this->get('/video/01')->assertForbidden();
        $this->get('/video/02')->assertForbidden();
        $this->get('/video/M2')->assertForbidden();
        $this->get('/video/22')->assertForbidden();
        $this->post('/progreso/02', ['segundos' => 10])->assertForbidden();
    }

    public function test_con_acceso_no_ve_el_aviso_ni_candados(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->get('/curso')->assertOk()
            ->assertDontSee('Solicita al administrador el acceso al curso completo')
            ->assertDontSee('"bloqueado":true', false);
    }

    public function test_con_acceso_ve_el_reproductor_y_el_video(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->get('/curso')->assertOk()->assertSee('Contenido del curso')->assertSee('"id":"16B"', false);

        $respuesta = $this->get('/video/01');
        $respuesta->assertOk();
        $this->assertSame('video/mp4', $respuesta->headers->get('Content-Type'));
    }

    public function test_el_video_se_puede_adelantar(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->get('/video/01', ['Range' => 'bytes=100-199'])
            ->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 100-199/1000');
    }

    public function test_el_video_se_entrega_por_trozos(): void
    {
        File::put($this->carpeta.'/Modulo 1 - Bienvenida/Video 01 - Bienvenido, así funciona este curso.mp4', str_repeat('x', 5 * 1024 * 1024));
        $this->actingAs(User::factory()->conAcceso()->create());

        // «Hasta el final» se responde con 512 KB; el navegador pide el resto después.
        $this->get('/video/01', ['Range' => 'bytes=0-'])
            ->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 0-524287/5242880');

        // El último trozo no se pasa del final del archivo.
        $this->get('/video/01', ['Range' => 'bytes=4980736-'])
            ->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 4980736-5242879/5242880');
    }

    public function test_solo_se_sirven_los_videos_de_la_lista(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->get('/video/99')->assertNotFound();
        $this->get('/video/..%2F..%2F.env')->assertNotFound();
        // Está en la lista pero el archivo no existe en la carpeta de prueba.
        $this->get('/video/02')->assertNotFound();
    }

    public function test_quitar_el_acceso_corta_los_videos_al_momento(): void
    {
        File::ensureDirectoryExists($this->carpeta.'/Modulo 1 - Bienvenida');
        File::put($this->carpeta.'/Modulo 1 - Bienvenida/Video 02 - Qué necesitas para tomar este curso.mp4', str_repeat('x', 1000));
        $usuario = User::factory()->conAcceso()->create();
        $this->actingAs($usuario)->get('/video/02')->assertOk();

        $usuario->update(['tiene_acceso' => false]);

        // Se queda solo con el de muestra.
        $this->actingAs($usuario->fresh())->get('/video/02')->assertForbidden();
        $this->get('/video/M1')->assertOk();
    }

    public function test_el_administrador_siempre_ve_el_curso(): void
    {
        $this->actingAs(User::factory()->create(['es_admin' => true, 'tiene_acceso' => false]));

        $this->get('/curso')->assertOk();
        $this->get('/video/01')->assertOk();
    }

    public function test_salir_cierra_la_sesion(): void
    {
        $this->actingAs(User::factory()->conAcceso()->create());

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
