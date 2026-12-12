<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Membuat instance aplikasi Laravel dengan konfigurasi dasar
return Application::configure(basePath: dirname(__DIR__))
// Mengatur jalur untuk file konfigurasi, penyedia layanan, dan rute aplikasi
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Mengatur jalur untuk file konfigurasi, penyedia layanan, dan rute aplikasi
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    
    // Mengatur jalur untuk file konfigurasi, penyedia layanan, dan rute aplikasi
    ->withExceptions(function (Exceptions $exceptions) {
        // Menentukan jalur untuk file konfigurasi, penyedia layanan, dan rute aplikasi
    })->create();
