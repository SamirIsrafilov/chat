<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function ($response, $e, $request) {
            // chat.js 419-u özü göstərir, ona görə JSON sorğularına toxunmuruq
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Səhifənin vaxtı bitmişdi, yenidən cəhd edin.']);
            }

            return $response;
        });
    })->create();