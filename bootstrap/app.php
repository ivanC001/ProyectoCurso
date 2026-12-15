<?php

use App\Http\Middleware\PedirDatos;
use App\Http\Middleware\RegistrarVisita;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Quien ya tiene la sesión abierta y vuelve a /login va directo al curso, no a la portada.
        $middleware->redirectUsersTo(fn () => route('curso'));

        // PedirDatos: recién iniciada la sesión, «Completa tus datos» si le faltan.
        $middleware->web(append: [RegistrarVisita::class, PedirDatos::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
