<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Verify2FAMiddleware;
use App\Http\Middleware\Verfiy2FMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Define middleware aliases (for easier reference)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'user' => \App\Http\Middleware\UserMiddleware::class,
            'clear_cookies' => \App\Http\Middleware\ClearSessionCookies::class,
        ]);

        // Add the 'Verify2FAMiddleware' to a 'twofactor' middleware group
        $middleware->appendToGroup('twofactor', [
            Verify2FAMiddleware::class,
        ]);


        $middleware->appendToGroup('admintwofactor', [
            Verfiy2FMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle exceptions
    })
    ->create();
