<?php

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaveController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\DatosController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\RegistroController;
use Illuminate\Support\Facades\Route;

// La página de venta es pública y es la portada del sitio.
Route::view('/', 'venta')->name('venta');
// Antes vivía en /web: los enlaces que ya se compartieron siguen funcionando.
Route::permanentRedirect('/web', '/');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);

    // Registro abierto: la cuenta nace sin acceso al curso (lo da el administrador).
    Route::get('/registro', [RegistroController::class, 'create'])->name('registro');
    // Sin throttle aquí: el controlador lleva su propio límite y lo explica en el formulario.
    Route::post('/registro', [RegistroController::class, 'store']);

    // «Olvidé mi contraseña»
    Route::get('/recuperar', [ClaveController::class, 'pedir'])->name('password.request');
    Route::post('/recuperar', [ClaveController::class, 'enviar'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/recuperar/{token}', [ClaveController::class, 'formulario'])->name('password.reset');
    Route::post('/recuperar/nueva', [ClaveController::class, 'guardar'])->middleware('throttle:6,1')->name('password.update');

    // «Continuar con Google» (registra o hace entrar). La vuelta es APP_URL + esta ruta, idéntica
    // a la de Google Cloud Console: https://blockersgroup.com/api/auth/google/callback y
    // http://localhost:8000/api/auth/google/callback.
    Route::get('/api/auth/google', [GoogleController::class, 'redirigir'])->name('google');
    Route::get('/api/auth/google/callback', [GoogleController::class, 'volver'])->name('google.callback');
});

// Todo lo demás pide la sesión iniciada.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // «Completa tus datos»: al iniciar sesión, mientras falten el nombre completo o el documento.
    Route::get('/completa-tus-datos', [DatosController::class, 'pedir'])->name('datos');
    Route::put('/completa-tus-datos', [DatosController::class, 'guardar'])->name('datos.guardar');
    Route::post('/completa-tus-datos/saltar', [DatosController::class, 'saltar'])->name('datos.saltar');

    // «Mi perfil»: sus datos personales y la contraseña.
    Route::get('/perfil', [PerfilController::class, 'editar'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::put('/perfil/clave', [PerfilController::class, 'clave'])->middleware('throttle:6,1')->name('perfil.clave');

    // El reproductor y los videos. Sin acceso al curso solo se ve el de muestra; el resto sale
    // con candado (el permiso «ver-video» lo comprueba en cada video).
    Route::get('/mis-cursos', [CursoController::class, 'lista'])->name('mis-cursos');
    Route::get('/curso', [CursoController::class, 'index'])->name('curso');
    Route::get('/video/{id}', [CursoController::class, 'video'])
        ->middleware('can:ver-video,id')
        ->name('video');
    // El reproductor avisa hasta dónde va en cada video (el avance que se ve en el panel).
    Route::post('/progreso/{id}', [CursoController::class, 'progreso'])
        ->middleware('can:ver-video,id')
        ->name('progreso');

    // El panel del administrador.
    Route::middleware('can:administrar')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/usuarios');
        Route::patch('/usuarios/{usuario}/acceso', [UsuarioController::class, 'acceso'])->name('usuarios.acceso');
        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario']);
    });
});
