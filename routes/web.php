<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\GreenhouseController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rate limiters
RateLimiter::for('login', function (Request $request) {
    return Limit::perMinute(5)->by($request->input('email').'|'.$request->ip());
});
RateLimiter::for('diagnosis', function (Request $request) {
    return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');

// Forgot Password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (\Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);
    // In a real app this would send an email. For FYP demo, just show a message.
    return back()->with('status', 'If an account exists with that email, a password reset link has been sent. Please check your inbox.');
})->name('password.email');


// Language Switch
Route::post('/language', [LanguageController::class, 'switch'])->name('language.switch');

// ============================================================
// FARMER & ADMIN SHARED ROUTES (Both roles can access)
// ============================================================
Route::middleware(['auth', 'farmer'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/greenhouse/{id}/chart-data', [DashboardController::class, 'getGreenhouseChartData'])
         ->name('dashboard.chart-data');
    
    // Diagnosis / Scanning - Available to both
    Route::get('/scan', [DiagnosisController::class, 'create'])->name('diagnosis.create');
    Route::post('/scan', [DiagnosisController::class, 'store'])->name('diagnosis.store')->middleware('throttle:diagnosis');
    Route::get('/diagnoses', [DiagnosisController::class, 'index'])->name('diagnosis.index');
    Route::get('/diagnoses/{diagnosis}', [DiagnosisController::class, 'show'])->name('diagnosis.show');
    Route::delete('/diagnoses/{diagnosis}', [DiagnosisController::class, 'destroy'])->name('diagnosis.destroy');

    // Quick Scan API
    Route::post('/api/quick-scan', [DiagnosisController::class, 'quickScan'])->name('api.quick-scan')->middleware('throttle:diagnosis');
    
    // Alerts - Available to both
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/alerts/{alert}/read', [AlertController::class, 'markAsRead'])->name('alerts.read');
    Route::post('/alerts/read-all', [AlertController::class, 'markAllAsRead'])->name('alerts.read-all');
    
    // Greenhouses - Farmers manage their own, Admin can see all
    Route::resource('greenhouses', GreenhouseController::class);
    Route::get('/greenhouse', [GreenhouseController::class, 'index'])->name('greenhouse.index');
    Route::post('/greenhouses/{greenhouse}/generate-data', [GreenhouseController::class, 'generateData'])
         ->name('greenhouses.generate-data');
    Route::get('/api/greenhouses/{greenhouse}/iot-readings', [GreenhouseController::class, 'getLatestReadings'])
         ->name('greenhouses.iot-readings');
    
    // Settings - Personal settings for both
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    
    // Profile - Both can edit their own profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
});

// ============================================================
// ADMIN ONLY ROUTES (System management - Farmers cannot access)
// ============================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/users', [AdminController::class, 'createUser'])->name('admin.users.create');
    
    // View all diagnoses across all farmers
    Route::get('/all-diagnoses', [AdminController::class, 'diagnoses'])->name('admin.diagnoses');
    Route::get('/diagnoses/{diagnosis}', [AdminController::class, 'showDiagnosis'])->name('admin.diagnosis.show');
    
    // System Statistics
    Route::get('/system-stats', [AdminController::class, 'stats'])->name('admin.stats');
    
    // System Configuration
    Route::get('/config', [AdminController::class, 'config'])->name('admin.config');
    Route::post('/config', [AdminController::class, 'updateConfig'])->name('admin.config.update');
    
    // Manage all greenhouses (Admin override)
    Route::get('/all-greenhouses', [AdminController::class, 'allGreenhouses'])->name('admin.greenhouses');
});

// PWA Routes
Route::get('/manifest.json', function () {
    return response()->json([
        'name' => 'Paddy Greenhouse Monitor',
        'short_name' => 'PaddyMonitor',
        'start_url' => '/',
        'display' => 'standalone',
        'background_color' => '#ffffff',
        'theme_color' => '#16a34a',
        'orientation' => 'portrait',
        'icons' => [
            [
                'src' => '/icon-192.png',
                'sizes' => '192x192',
                'type' => 'image/png'
            ],
            [
                'src' => '/icon-512.png',
                'sizes' => '512x512',
                'type' => 'image/png'
            ]
        ]
    ]);
});

Route::get('/sw.js', function () {
    return response()->file(public_path('sw.js'));
});

// Threshold management
Route::post('/settings/thresholds', [\App\Http\Controllers\SettingsController::class, 'saveThresholds'])->name('settings.thresholds')->middleware('auth');
Route::get('/api/settings/thresholds', [\App\Http\Controllers\SettingsController::class, 'getThresholds'])->name('settings.thresholds.get')->middleware('auth');
