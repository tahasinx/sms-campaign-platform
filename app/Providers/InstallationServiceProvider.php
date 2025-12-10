<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class InstallationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $lockFile = storage_path('install.lock');
        $isInstalling = !file_exists($lockFile);

        if ($isInstalling || request()->is('install*')) {
            Config::set('session.driver', 'file');

            $sessionPath = storage_path('framework/sessions');
            if (!is_dir($sessionPath)) {
                @mkdir($sessionPath, 0755, true);
            }
        }
    }
}

