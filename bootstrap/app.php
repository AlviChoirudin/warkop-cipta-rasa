<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        if (env('TRUST_VERCEL_PROXY', false)) {
            $middleware->trustProxies(
                at: '*',
                headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
            );
        }

        $middleware->alias([
            'pemilik' => App\Http\Middleware\KhususPemilik::class,
            'aktif' => App\Http\Middleware\AkunAktif::class,
        ]);
        // Ganti kata sandi mengakhiri sesi lama akun tersebut.
        $middleware->web(append: [
            Illuminate\Session\Middleware\AuthenticateSession::class,
            App\Http\Middleware\BalasanPanel::class,
        ]);
        $middleware->redirectGuestsTo('/masuk');
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
