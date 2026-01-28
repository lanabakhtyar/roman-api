<?php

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
    ->withMiddleware(function (Middleware $middleware) {
        //this middleware object is for handling the cors setting
            $middleware->append(HandleCors::class);
            //this is just a function that checks a condition, here we specify it as a "middleware"
            //due to the nature of the condition handling it is like a gate/middleware where the request that is being sent needs to be checked for a condition before being passed into to api endpoint
            $middleware->alias(['role'=>\App\Http\Middleware\RoleMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
