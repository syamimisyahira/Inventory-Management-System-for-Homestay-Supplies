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
    
    ->withMiddleware(function ($middleware) {
        $middleware->alias([
            'check.login' => \App\Http\Middleware\CheckLogin::class,
            'admin.only' => \App\Http\Middleware\AdminOnly::class,
            'staff.only' => \App\Http\Middleware\StaffOnly::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
