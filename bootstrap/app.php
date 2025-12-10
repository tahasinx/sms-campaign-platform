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
    ->withProviders([
        \App\Providers\InstallationBootstrapServiceProvider::class,
        \App\Providers\InstallationServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'check.installation' => \App\Http\Middleware\CheckInstallation::class,
        ]);
        
        // Exclude install routes from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'install/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Return JSON responses for install routes on errors
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if ($request->is('install/*') || $request->routeIs('install.*')) {
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                        'error' => config('app.debug') ? [
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'trace' => $e->getTraceAsString(),
                        ] : null,
                    ], $e->getCode() >= 400 && $e->getCode() < 600 ? $e->getCode() : 500);
                }
            }
        });
    })->create();
