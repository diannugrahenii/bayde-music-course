<?php

use App\Http\Middleware\CheckMustChangePassword;
use App\Http\Middleware\EnsureStafRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Registrasi alias middleware
        $middleware->alias([
            'force.password.change' => CheckMustChangePassword::class,
            'role'                  => EnsureStafRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e, $request) {
            $isExpired = $e instanceof TokenMismatchException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 419);

            if ($isExpired && $request->is('login*', 'siswa/login*')) {
                $targetUrl = $request->is('siswa/login*')
                    ? url('/siswa/login')
                    : url('/login');

                return redirect($targetUrl)
                    ->withInput($request->except(['password', 'password_confirmation']))
                    ->withErrors([
                        'login' => 'Sesi halaman sudah berakhir karena terlalu lama dibuka. Silakan masukkan kembali data login kamu.',
                    ]);
            }
        });
    })->create();