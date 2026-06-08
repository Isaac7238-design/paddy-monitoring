<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'  => \App\Http\Middleware\Admin::class,
            'farmer' => \App\Http\Middleware\Farmer::class,
        ]);

        // CSRF exceptions (login/register use their own token via @csrf in the form)
        $middleware->validateCsrfTokens(except: [
            '/login',
            '/logout',
            '/register',
            '/api/*',
            '/scan',
        ]);

        // Apply to all web routes
        $middleware->web(\App\Http\Middleware\SetLocale::class);
        $middleware->web(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
