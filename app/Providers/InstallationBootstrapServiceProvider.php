<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class InstallationBootstrapServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $envFile  = base_path('.env');
        $lockFile = storage_path('install.lock');
        $appKey   = env('APP_KEY');

        $isInstalling = !file_exists($lockFile) && (!file_exists($envFile) || empty($appKey));

        if (!$isInstalling) {
            return;
        }

        // Ensure .env exists (copy example or create minimal)
        if (!file_exists($envFile)) {
            $envExample = base_path('.env.example');
            if (file_exists($envExample)) {
                @copy($envExample, $envFile);
            } else {
                $minimalEnv = "APP_NAME=Laravel\nAPP_ENV=local\nAPP_KEY=\nAPP_DEBUG=true\nAPP_URL=http://localhost\nSESSION_DRIVER=file\n";
                @file_put_contents($envFile, $minimalEnv);
            }
        }

        // Ensure APP_KEY and SESSION_DRIVER are set for bootstrap
        if (file_exists($envFile)) {
            try {
                $envContent = file_get_contents($envFile);
                $needsUpdate = false;

                if (empty($appKey)) {
                    $key = 'base64:' . base64_encode(random_bytes(32));
                    if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
                        $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $envContent);
                    } else {
                        $envContent = "APP_KEY={$key}\n" . $envContent;
                    }
                    config(['app.key' => $key]);
                    $needsUpdate = true;
                }

                if (preg_match('/^SESSION_DRIVER=.*$/m', $envContent)) {
                    $envContent = preg_replace('/^SESSION_DRIVER=.*$/m', 'SESSION_DRIVER=file', $envContent);
                    $needsUpdate = true;
                } else {
                    $envContent .= "\nSESSION_DRIVER=file\n";
                    $needsUpdate = true;
                }

                if ($needsUpdate) {
                    @file_put_contents($envFile, $envContent);
                }
            } catch (\Exception $e) {
                // Silent fail; installer UI will surface issues
            }
        }
    }

    public function boot(): void
    {
        //
    }
}

