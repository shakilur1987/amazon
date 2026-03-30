<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\AiSettingsController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

// Admin Redirect
Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {

    // Guest Routes
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login']);
    });

    // Authenticated Admin Routes
    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Product Management (AI Route must come BEFORE Resource)
        Route::post('products/ai-generate', [AdminProductController::class, 'generateFromAI'])->name('products.ai-generate');
        Route::patch('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle_status');
        Route::resource('products', AdminProductController::class)->except(['show']);

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Media Management
        Route::get('media/api', [MediaController::class, 'apiIndex'])->name('media.api.index');
        Route::resource('media', MediaController::class)->except(['create', 'edit', 'show']);

        // Profile Management
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        // Super Admin Only Routes
        Route::middleware('can:manage-team')->group(function () {
            // Team Management
            Route::get('team', [TeamController::class, 'index'])->name('team.index');
            Route::get('team/create', [TeamController::class, 'create'])->name('team.create');
            Route::post('team', [TeamController::class, 'store'])->name('team.store');
            Route::patch('team/{user}/toggle-status', [TeamController::class, 'toggleStatus'])->name('team.toggle-status');

            // AI Content Engine Settings
            Route::get('settings/ai', [AiSettingsController::class, 'index'])->name('settings.ai');
            Route::post('settings/ai', [AiSettingsController::class, 'update'])->name('settings.ai.update');
        });
    });
});