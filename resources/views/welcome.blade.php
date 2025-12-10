<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bulk SMS Platform - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-4xl w-full text-center">
            <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12">
                <div class="mb-8">
                    <i class="fas fa-sms text-6xl text-blue-600 mb-4"></i>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                        Bulk SMS Platform
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        Professional SMS Marketing & Communication Platform
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <div class="p-6 bg-blue-50 rounded-lg">
                        <i class="fas fa-paper-plane text-3xl text-blue-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-900 mb-2">Bulk Messaging</h3>
                        <p class="text-sm text-gray-600">Send thousands of SMS at once</p>
                    </div>
                    <div class="p-6 bg-green-50 rounded-lg">
                        <i class="fas fa-chart-line text-3xl text-green-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-900 mb-2">Analytics</h3>
                        <p class="text-sm text-gray-600">Track delivery and engagement</p>
                    </div>
                    <div class="p-6 bg-purple-50 rounded-lg">
                        <i class="fas fa-users text-3xl text-purple-600 mb-3"></i>
                        <h3 class="font-semibold text-gray-900 mb-2">Contact Management</h3>
                        <p class="text-sm text-gray-600">Organize and segment contacts</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @if(!file_exists(storage_path('app/installed')))
                    <a href="{{ route('install.index') }}" 
                       class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-download mr-2"></i> Start Installation
                    </a>
                    @else
                    <a href="{{ route('login') }}" 
                       class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login to Dashboard
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
