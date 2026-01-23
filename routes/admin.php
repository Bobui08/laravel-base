<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (login)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated admin routes
    Route::middleware(['auth', 'role:admin'])->group(function () {
        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Products CRUD
        Route::resource('products', ProductController::class);

        // Posts CRUD
        Route::resource('posts', PostController::class);

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Users CRUD
        Route::resource('users', UserController::class);

        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::put('/settings/general', [SettingController::class, 'updateGeneral'])->name('settings.general');
        Route::put('/settings/seo', [SettingController::class, 'updateSeo'])->name('settings.seo');
        Route::put('/settings/social', [SettingController::class, 'updateSocial'])->name('settings.social');
    });
});
