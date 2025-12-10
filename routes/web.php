<?php

use App\Http\Controllers\InstallController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactGroupController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\TemplateGroupController;
use App\Http\Controllers\SmsGatewayController;
use Illuminate\Support\Facades\Route;

// Installation routes (only accessible if not installed)
Route::middleware(['web', 'check.installation'])->group(function () {
    Route::get('/install', [InstallController::class, 'index'])->name('install.index');
    Route::post('/install/check-requirements', [InstallController::class, 'checkRequirements'])->name('install.check-requirements');
    Route::post('/install/check-database', [InstallController::class, 'checkDatabase'])->name('install.check-database');
    Route::post('/install', [InstallController::class, 'install'])->name('install.store');
});

// Welcome page
Route::get('/', function () {
    if (file_exists(storage_path('install.lock'))) {
        return redirect()->route('login');
    }
    return view('welcome');
})->name('home');

// Authentication routes
Route::middleware(['web', 'check.installation'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Protected routes
Route::middleware(['web', 'auth', 'check.installation'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Contacts
    Route::resource('contacts', ContactController::class);
    Route::post('contacts/import', [ContactController::class, 'import'])->name('contacts.import');
    Route::get('contacts/download-sample', [ContactController::class, 'downloadSample'])->name('contacts.download-sample');
    Route::post('contacts/bulk-delete', [ContactController::class, 'bulkDelete'])->name('contacts.bulk-delete');
    
    // Contact Groups
    Route::resource('contact-groups', ContactGroupController::class);
    Route::get('contact-groups/{contactGroup}/export', [ContactGroupController::class, 'export'])->name('contact-groups.export');
    Route::post('contact-groups/{contactGroup}/import', [ContactGroupController::class, 'import'])->name('contact-groups.import');
    Route::post('contact-groups/{contactGroup}/add-to-dnc', [ContactGroupController::class, 'addToDnc'])->name('contact-groups.add-to-dnc');
    
    // Campaigns
    Route::resource('campaigns', CampaignController::class);
    Route::post('campaigns/{campaign}/add-template', [CampaignController::class, 'addTemplate'])->name('campaigns.add-template');
    Route::post('campaigns/{campaign}/remove-template', [CampaignController::class, 'removeTemplate'])->name('campaigns.remove-template');
    Route::post('campaigns/{campaign}/add-contact-group', [CampaignController::class, 'addContactGroup'])->name('campaigns.add-contact-group');
    Route::post('campaigns/{campaign}/remove-contact-group', [CampaignController::class, 'removeContactGroup'])->name('campaigns.remove-contact-group');
    Route::post('campaigns/{campaign}/start', [CampaignController::class, 'start'])->name('campaigns.start');
    
    // Templates
    Route::resource('templates', TemplateController::class);
    
    // Template Groups
    Route::post('template-groups', [TemplateGroupController::class, 'store'])->name('template-groups.store');
    Route::put('template-groups/{templateGroup}', [TemplateGroupController::class, 'update'])->name('template-groups.update');
    Route::delete('template-groups/{templateGroup}', [TemplateGroupController::class, 'destroy'])->name('template-groups.destroy');
    
    // SMS Gateways
    Route::resource('sms-gateways', SmsGatewayController::class);
    Route::post('sms-gateways/{smsGateway}/test', [SmsGatewayController::class, 'test'])->name('sms-gateways.test');
});
