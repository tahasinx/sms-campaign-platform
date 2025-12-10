<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lockFile = storage_path('install.lock');
        $envFile  = base_path('.env');

        $installed = File::exists($lockFile) && File::exists($envFile);

        $path = $request->path();
        $isInstallRoute = $path === 'install' || str_starts_with($path, 'install/');
        $isApiRoute     = str_starts_with($path, 'api/');

        // If installed, block install routes (except completion page)
        if ($installed) {
            if ($isInstallRoute && !$request->is('install/complete')) {
                return redirect()->route('login');
            }
            return $next($request);
        }

        // Not installed: allow install and api routes, redirect everything else
        if ($isInstallRoute || $isApiRoute) {
            return $next($request);
        }

        return redirect()->route('install.index');
    }
}
