<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware){
        $middleware->alias([
            'role' => EnsureRole::class,
        ]);
    //      $middleware->alias([
    //     'role' => \App\Http\Middleware\RoleMiddleware::class,
    // ]);
       // Active le middleware CORS
        $middleware->append(HandleCors::class);

        // Configuration CORS
        $middleware->group('api', [
            HandleCors::class.':paths=api/*,sanctum/csrf-cookie;allowed_origins=http://localhost:4200;allowed_methods=*;allowed_headers=*;supports_credentials=true',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
