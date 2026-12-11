<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // Register the web, console, and broadcast channel routes.
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Trust Render's reverse proxy headers for HTTPS and client IPs.
        $middleware->trustProxies(at: '*');

        // Register custom route middleware aliases for access control.
        $middleware->alias([
            'active.student' => \App\Http\Middleware\EnsureUserIsActive::class,
            'professor' => \App\Http\Middleware\EnsureUserIsProfessor::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();