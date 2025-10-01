<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            //Las rutas de auth necesitan sesión/CSRF → GRUPO WEB
            \Illuminate\Support\Facades\Route::middleware('web')->group(function () {
                require base_path('routes/auth.php');

                // Dashboard (HOME) → empleados
                \Illuminate\Support\Facades\Route::get('/dashboard', fn () => redirect('/empleados'))
                    ->name('dashboard');
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // No reemplazar el stack web
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
        ]);

        // Alias de middlewares en web.php
        $middleware->alias([
            'auth'     => \App\Http\Middleware\Authenticate::class,
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Personalizar páginas de error (opcional)
    })
    ->create();

