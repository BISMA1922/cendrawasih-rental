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
        // Belum login: area pelanggan (/akun) -> halaman masuk pelanggan, area admin -> login admin
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('akun', 'akun/*')
            ? route('portal.login')
            : route('login'));

        // Sudah login tapi membuka halaman masuk/daftar
        $middleware->redirectUsersTo(fn (Request $request) => $request->is('masuk', 'daftar')
            ? route('portal.dashboard')
            : route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
