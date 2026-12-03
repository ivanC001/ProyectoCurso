<?php

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

// La página de venta es pública y es la portada del sitio.
Route::view('/', 'venta')->name('venta');
// Antes vivía en /web: los enlaces que ya se compartieron siguen funcionando.
Route::permanentRedirect('/web', '/');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // El reproductor (sin acceso, enseña un aviso) y los videos, que piden el permiso.
    Route::get('/curso', [CursoController::class, 'index'])->name('curso');
    Route::get('/video/{id}', [CursoController::class, 'video'])
        ->middleware('can:ver-curso')
        ->name('video');
    // El reproductor avisa hasta dónde va en cada video (el avance que se ve en el panel).
    Route::post('/progreso/{id}', [CursoController::class, 'progreso'])
        ->middleware('can:ver-curso')
        ->name('progreso');

    // El panel del administrador.
    Route::middleware('can:administrar')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/usuarios');
        Route::patch('/usuarios/{usuario}/acceso', [UsuarioController::class, 'acceso'])->name('usuarios.acceso');
        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario']);
    });
});
