<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Installation - Bulk SMS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Vertical Sidebar Stepper -->
        <div class="w-64 bg-white border-r border-gray-200 flex flex-col">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cog text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">Installation</h1>
                        <p class="text-xs text-gray-500">Bulk SMS Platform</p>
                    </div>
                </div>
            </div>
            
            <div class="flex-1 p-4">
                <nav class="space-y-2">
                    <div class="step-item" data-step="1">
                        <div class="flex items-center space-x-3 p-3 rounded-lg cursor-pointer transition">
                            <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0">
                                <span>1</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-700">Requirements</div>
                                <div class="text-xs text-gray-500">System check</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-item" data-step="2">
                        <div class="flex items-center space-x-3 p-3 rounded-lg cursor-pointer transition">
                            <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0">
                                <span>2</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-700">Database</div>
                                <div class="text-xs text-gray-500">Connection setup</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-item" data-step="3">
                        <div class="flex items-center space-x-3 p-3 rounded-lg cursor-pointer transition">
                            <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0">
                                <span>3</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-700">Settings</div>
                                <div class="text-xs text-gray-500">App configuration</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-item" data-step="4">
                        <div class="flex items-center space-x-3 p-3 rounded-lg cursor-pointer transition">
                            <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0">
                                <span>4</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-700">Admin Account</div>
                                <div class="text-xs text-gray-500">Create admin user</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="step-item" data-step="5">
                        <div class="flex items-center space-x-3 p-3 rounded-lg cursor-pointer transition">
                            <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0">
                                <span>5</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-700">Install</div>
                                <div class="text-xs text-gray-500">Finalize setup</div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <div class="flex-1 overflow-y-auto">
                <div class="max-w-2xl mx-auto p-8">
                    <!-- Step 1: Requirements -->
                    <div id="step-1-content" class="step-content">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">System Requirements</h2>
                            <p class="text-gray-600">Verify that your server meets all requirements</p>
                        </div>
                        <div id="requirements-check" class="space-y-2 mb-6">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">Checking requirements...</span>
                                <i class="fas fa-spinner fa-spin text-blue-600"></i>
                            </div>
                        </div>
                        <button onclick="checkRequirements()" 
                                class="w-full bg-blue-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition flex items-center justify-center">
                            <i class="fas fa-check-circle mr-2"></i> Check Requirements
                        </button>
                    </div>

                    <!-- Step 2: Database -->
                    <div id="step-2-content" class="step-content hidden">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Database Configuration</h2>
                            <p class="text-gray-600">Configure your database connection</p>
                        </div>
                        <form id="database-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Database Host</label>
                                <input type="text" name="host" value="127.0.0.1" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Database Name</label>
                                <input type="text" name="database" value="bulk_sms" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                                    <input type="text" name="username" value="root" required 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                                    <input type="password" name="password" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                </div>
                            </div>
                            <button type="button" onclick="testDatabase()" 
                                    class="w-full bg-green-600 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-green-700 transition flex items-center justify-center">
                                <i class="fas fa-plug mr-2"></i> Test Connection
                            </button>
                        </form>
                    </div>

                    <!-- Step 3: Settings -->
                    <div id="step-3-content" class="step-content hidden">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Application Settings</h2>
                            <p class="text-gray-600">Configure your application details</p>
                        </div>
                        <form id="app-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Application Name</label>
                                <input type="text" name="app_name" value="Bulk SMS Platform" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Application URL</label>
                                <input type="url" name="app_url" value="{{ url('/') }}" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                        </form>
                    </div>

                    <!-- Step 4: Admin -->
                    <div id="step-4-content" class="step-content hidden">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Admin Account</h2>
                            <p class="text-gray-600">Create your administrator account</p>
                        </div>
                        <form id="admin-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                                <input type="text" name="admin_name" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                                <input type="email" name="admin_email" required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                                    <input type="password" name="admin_password" required minlength="8"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                                    <input type="password" name="admin_password_confirmation" required minlength="8"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                </div>
                            </div>
                            <p class="text-xs text-gray-500">Password must be at least 8 characters</p>
                        </form>
                    </div>

                    <!-- Step 5: Install -->
                    <div id="step-5-content" class="step-content hidden">
                        <div class="mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Installing Application</h2>
                            <p class="text-gray-600">Please wait while we set up your application</p>
                        </div>
                        <div id="install-progress" class="space-y-2">
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <span class="text-sm text-gray-700">Preparing installation...</span>
                                <i class="fas fa-spinner fa-spin text-blue-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Navigation -->
            <div class="border-t border-gray-200 bg-white p-4">
                <div class="max-w-2xl mx-auto flex justify-between items-center">
                    <button id="prev-btn" onclick="previousStep()" 
                            class="hidden px-4 py-2 text-gray-700 hover:text-gray-900 font-medium transition">
                        <i class="fas fa-arrow-left mr-2"></i> Previous
                    </button>
                    <div class="flex-1"></div>
                    <button id="next-btn" onclick="nextStep()" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                        Next <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    let currentStep = 1;
    const totalSteps = 5;

    function updateStepper(step) {
        document.querySelectorAll('.step-item').forEach((item, index) => {
            const indicator = item.querySelector('.step-indicator');
            const num = index + 1;
            
            if (num < step) {
                indicator.className = 'step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-blue-600 text-white flex-shrink-0';
                indicator.innerHTML = '<i class="fas fa-check text-xs"></i>';
                item.querySelector('.text-gray-700').classList.add('text-blue-600');
            } else if (num === step) {
                indicator.className = 'step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-blue-600 text-white flex-shrink-0';
                indicator.innerHTML = `<span>${num}</span>`;
                item.querySelector('.text-gray-700').classList.add('text-blue-600');
                item.querySelector('.step-item > div').classList.add('bg-blue-50');
            } else {
                indicator.className = 'step-indicator w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold bg-gray-200 text-gray-600 flex-shrink-0';
                indicator.innerHTML = `<span>${num}</span>`;
                item.querySelector('.text-gray-700')?.classList.remove('text-blue-600');
                item.querySelector('.step-item > div')?.classList.remove('bg-blue-50');
            }
        });
    }

    function showStep(step) {
        document.querySelectorAll('.step-content').forEach(s => s.classList.add('hidden'));
        document.getElementById(`step-${step}-content`).classList.remove('hidden');
        
        document.getElementById('prev-btn').classList.toggle('hidden', step === 1);
        document.getElementById('next-btn').classList.toggle('hidden', step === totalSteps);
        
        currentStep = step;
        updateStepper(step);
    }

    function nextStep() {
        if (currentStep === 1) {
            checkRequirements();
            return;
        }
        if (currentStep === 2) {
            testDatabase();
            return;
        }
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
        } else {
            install();
        }
    }

    function previousStep() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    }

    function checkRequirements() {
        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Checking...';

        fetch('{{ route("install.check-requirements") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(async r => {
            if (!r.ok) throw new Error(`HTTP ${r.status}`);
            return r.json();
        })
        .then(data => {
            const container = document.getElementById('requirements-check');
            container.innerHTML = '';
            
            if (!data.requirements) {
                throw new Error(data.message || 'Invalid response');
            }
            
            Object.entries({...data.requirements, ...data.writable_paths}).forEach(([key, met]) => {
                const div = document.createElement('div');
                div.className = `flex items-center justify-between p-3 rounded-lg ${met ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}`;
                div.innerHTML = `
                    <span class="text-sm font-medium ${met ? 'text-green-800' : 'text-red-800'}">${key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                    <i class="fas fa-${met ? 'check-circle text-green-600' : 'times-circle text-red-600'}"></i>
                `;
                container.appendChild(div);
            });
            
            if (data.all_met) {
                setTimeout(() => {
                    currentStep++;
                    showStep(currentStep);
                }, 1000);
            } else {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Check Requirements';
            }
        })
        .catch(error => {
            document.getElementById('requirements-check').innerHTML = `
                <div class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                    <i class="fas fa-exclamation-circle mr-2"></i>${error.message}
                </div>
            `;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Check Requirements';
        });
    }

    function testDatabase() {
        const form = document.getElementById('database-form');
        const formData = new FormData(form);
        const btn = event.target;
        
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Testing...';
        
        fetch('{{ route("install.check-database") }}', {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest'},
            body: formData,
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const msg = document.createElement('div');
                msg.className = 'mt-3 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm text-center';
                msg.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + data.message;
                form.appendChild(msg);
                setTimeout(() => {
                    currentStep++;
                    showStep(currentStep);
                }, 1000);
            } else {
                alert('Database connection failed: ' + data.message);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-plug mr-2"></i> Test Connection';
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plug mr-2"></i> Test Connection';
        });
    }

    function install() {
        const data = {};
        ['database-form', 'app-form', 'admin-form'].forEach(formId => {
            const form = document.getElementById(formId);
            if (form) {
                new FormData(form).forEach((value, key) => data[key] = value);
            }
        });
        
        data.db_host = data.host || '127.0.0.1';
        data.db_database = data.database || 'bulk_sms';
        data.db_username = data.username || 'root';
        data.db_password = data.password || '';
        if (!data.admin_password_confirmation) {
            data.admin_password_confirmation = data.admin_password;
        }
        
        const progressDiv = document.getElementById('install-progress');
        const steps = ['Updating configuration...', 'Connecting to database...', 'Creating tables...', 'Creating admin...', 'Finalizing...'];
        let stepIndex = 0;
        
        const updateProgress = () => {
            if (stepIndex < steps.length) {
                progressDiv.innerHTML = `
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <span class="text-sm text-gray-700">${steps[stepIndex]}</span>
                        <i class="fas fa-spinner fa-spin text-blue-600"></i>
                    </div>
                `;
            }
        };
        
        updateProgress();
        const interval = setInterval(() => {
            stepIndex++;
            if (stepIndex < steps.length) updateProgress();
            else clearInterval(interval);
        }, 2000);
        
        fetch('{{ route("install.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data),
            credentials: 'same-origin'
        })
        .then(async r => {
            clearInterval(interval);
            const text = await r.text();
            const data = JSON.parse(text);
            
            if (data.success) {
                progressDiv.innerHTML = `
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-center">
                        <i class="fas fa-check-circle text-2xl mb-2"></i>
                        <p class="font-semibold">Installation Complete!</p>
                        <p class="text-sm mt-1">Redirecting...</p>
                    </div>
                `;
                setTimeout(() => window.location.href = data.redirect || '{{ route("login") }}', 1500);
            } else {
                progressDiv.innerHTML = `
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                        <p class="font-semibold mb-2">Installation Failed</p>
                        <p class="text-sm">${data.message}</p>
                        <button onclick="location.reload()" class="mt-3 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Try Again</button>
                    </div>
                `;
            }
        })
        .catch(error => {
            clearInterval(interval);
            progressDiv.innerHTML = `
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                    <p class="font-semibold mb-2">Error</p>
                    <p class="text-sm">${error.message}</p>
                    <button onclick="location.reload()" class="mt-3 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Try Again</button>
                </div>
            `;
        });
    }

    showStep(1);
    </script>
</body>
</html>
