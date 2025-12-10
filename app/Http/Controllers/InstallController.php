<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class InstallController extends Controller
{
    public function __construct()
    {
        if (!File::exists(storage_path('install.lock'))) {
            config(['session.driver' => 'file']);
        }
    }

    public function index()
    {
        if ($this->isInstalled()) {
            return redirect()->route('login');
        }
        return view('install.index');
    }

    public function checkRequirements(Request $request)
    {
        try {
            $requirements = [
                'php_version' => version_compare(PHP_VERSION, '8.1.0', '>='),
                'pdo' => extension_loaded('pdo'),
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'mbstring' => extension_loaded('mbstring'),
                'openssl' => extension_loaded('openssl'),
                'tokenizer' => extension_loaded('tokenizer'),
                'json' => extension_loaded('json'),
                'curl' => extension_loaded('curl'),
                'fileinfo' => extension_loaded('fileinfo'),
            ];

            $writablePaths = [
                'storage' => is_writable(storage_path()),
                'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
            ];

            return response()->json([
                'requirements' => $requirements,
                'writable_paths' => $writablePaths,
                'all_met' => !in_array(false, $requirements) && !in_array(false, $writablePaths),
            ]);
        } catch (\Exception $e) {
            Log::error('Requirements check failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error checking requirements: ' . $e->getMessage(),
                'requirements' => [],
                'writable_paths' => [],
                'all_met' => false,
            ], 500);
        }
    }

    public function checkDatabase(Request $request)
    {
        try {
            $request->validate([
                'host' => 'required',
                'database' => 'required',
                'username' => 'required',
                'password' => 'nullable',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        try {
            $pdo = $this->createPdoConnection($request->host, $request->username, $request->password ?? '');
            $databaseName = $request->database;
            
            if (!$this->databaseExists($pdo, $databaseName)) {
                $this->createDatabase($pdo, $databaseName);
                $message = "Database '{$databaseName}' has been created.";
            } else {
                $this->testDatabaseConnection($request->host, $request->database, $request->username, $request->password ?? '');
                $message = "Database '{$databaseName}' exists and connection successful.";
            }

            return response()->json(['success' => true, 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database connection failed: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function install(Request $request)
    {
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        try {
            $request->validate([
                'db_host' => 'required',
                'db_database' => 'required',
                'db_username' => 'required',
                'db_password' => 'nullable',
                'admin_name' => 'required|string|max:255',
                'admin_email' => 'required|email',
                'admin_password' => 'required|min:8',
                'admin_password_confirmation' => 'required_with:admin_password|same:admin_password',
                'app_name' => 'required|string|max:255',
                'app_url' => 'required|url',
            ], [
                'admin_password_confirmation.same' => 'The password confirmation does not match.',
                'admin_password.min' => 'The password must be at least 8 characters.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        try {
            Log::info('Installation started', ['email' => $request->admin_email]);
            
            // Update .env file
            $this->updateEnvFile($request);
            
            // Clear caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            
            // Ensure database exists
            $pdo = $this->createPdoConnection($request->db_host, $request->db_username, $request->db_password ?? '');
            if (!$this->databaseExists($pdo, $request->db_database)) {
                $this->createDatabase($pdo, $request->db_database);
            }

            // Configure and test database connection
            $this->configureDatabase($request);
            $this->testDatabaseConnection($request->db_host, $request->db_database, $request->db_username, $request->db_password ?? '');

            // Run migrations
            Artisan::call('migrate', ['--force' => true, '--database' => 'mysql']);
            Log::info('Migrations completed');

            // Seed roles
            Artisan::call('db:seed', ['--class' => 'RoleSeeder', '--force' => true]);
            Log::info('Roles seeded');

            // Create or update admin user
            $admin = $this->createAdminUser($request);

            // Create installation lock file
            File::put(storage_path('install.lock'), date('Y-m-d H:i:s'));
            Log::info('Installation completed successfully');

            return response()->json([
                'success' => true,
                'message' => 'Installation completed successfully!',
                'redirect' => route('login'),
            ], 200, [
                'Content-Type' => 'application/json',
                'X-Accel-Buffering' => 'no',
                'Cache-Control' => 'no-cache',
            ]);
        } catch (\Exception $e) {
            Log::error('Installation error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Installation failed: ' . $e->getMessage(),
                'details' => config('app.debug') ? $e->getTraceAsString() : null,
            ], 400);
        }
    }

    protected function createPdoConnection($host, $username, $password)
    {
        $port = env('DB_PORT', '3306');
        $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
        return new \PDO($dsn, $username, $password, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
    }

    protected function databaseExists($pdo, $databaseName)
    {
        $stmt = $pdo->prepare("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
        $stmt->execute([$databaseName]);
        return $stmt->rowCount() > 0;
    }

    protected function createDatabase($pdo, $databaseName)
    {
        $escapedDbName = '`' . str_replace('`', '``', $databaseName) . '`';
        $pdo->exec("CREATE DATABASE {$escapedDbName} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        if (!$this->databaseExists($pdo, $databaseName)) {
            throw new \Exception("Database creation failed - verification failed");
        }
        
        Log::info("Database '{$databaseName}' created successfully");
    }

    protected function configureDatabase(Request $request)
    {
        config([
            'database.default' => 'mysql',
            'database.connections.mysql' => [
                'driver' => 'mysql',
                'host' => $request->db_host,
                'port' => env('DB_PORT', '3306'),
                'database' => $request->db_database,
                'username' => $request->db_username,
                'password' => $request->db_password ?? '',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
            ],
        ]);
        DB::purge('mysql');
    }

    protected function testDatabaseConnection($host, $database, $username, $password)
    {
        try {
            DB::connection('mysql')->getPdo();
            Log::info('Database connection successful');
        } catch (\Exception $e) {
            Log::error('Database connection failed', ['error' => $e->getMessage()]);
            throw new \Exception('Database connection failed: ' . $e->getMessage());
        }
    }

    protected function createAdminUser(Request $request)
    {
        $existingUser = DB::table('users')->where('email', $request->admin_email)->first();

        if ($existingUser) {
            DB::table('users')->where('email', $request->admin_email)->update([
                'name' => $request->admin_name,
                'password' => Hash::make($request->admin_password),
                'updated_at' => now(),
            ]);
            $admin = User::where('email', $request->admin_email)->first();
            Log::info('Admin user updated', ['id' => $admin->id]);
        } else {
            $admin = User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
            ]);
            Log::info('Admin user created', ['id' => $admin->id]);
        }

        // Assign admin role if Spatie Permission is available
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            try {
                $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
                if (!$admin->hasRole('admin')) {
                    $admin->assignRole($adminRole);
                }
            } catch (\Exception $e) {
                Log::warning('Role assignment failed: ' . $e->getMessage());
            }
        }

        return $admin;
    }

    protected function updateEnvFile(Request $request)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        $updates = [
            'APP_NAME' => $request->app_name,
            'APP_URL' => $request->app_url,
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $request->db_host,
            'DB_PORT' => '3306',
            'DB_DATABASE' => $request->db_database,
            'DB_USERNAME' => $request->db_username,
            'DB_PASSWORD' => $request->db_password ?? '',
            'SESSION_DRIVER' => 'file',
        ];

        foreach ($updates as $key => $value) {
            if (preg_match("/^{$key}=/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $envContent);
            } else {
                $envContent .= "\n{$key}={$value}";
            }
        }

        File::put($envPath, $envContent);
        config(['session.driver' => 'file']);
    }

    protected function isInstalled()
    {
        return File::exists(storage_path('install.lock')) && File::exists(base_path('.env'));
    }
}
