<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;
use App\Http\Middleware\IsClient;
use App\Http\Middleware\IsSupport;
use Illuminate\Http\Middleware\HandleCors;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

       $middleware->appendToGroup('api', [
            HandleCors::class,
        ]);

        $middleware->alias([
            'client' => IsClient::class,
            'support' => IsSupport::class,
        ]);


    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
