<?php

use App\Http\Middleware\EnsureOwnerAuthenticated;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'owner.auth' => EnsureOwnerAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Safe Error Handling: tangani AuthenticationException sebagai 401 untuk API/JSON
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Silakan masuk terlebih dahulu.',
                ], 401);
            }

            return redirect()->route('login');
        });

        // Di mode non-debug/produksi, jangan pernah bocorkan stack trace atau query DB ke client
        $exceptions->render(function (\Throwable $e, Request $request) {
            if (!config('app.debug') && ($request->expectsJson() || $request->is('api/*'))) {
                $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
                if ($status >= 500) {
                    Log::error('Server exception', [
                        'message' => $e->getMessage(),
                        'path' => $request->path(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Terjadi kesalahan internal pada server. Silakan coba beberapa saat lagi.',
                    ], 500);
                }
            }

            return null;
        });
    })->create();
