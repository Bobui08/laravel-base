<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SitemapController;
use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\Route;


// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Public product routes
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/featured', [ProductController::class, 'featured']);
    Route::get('/category/{categorySlug}', [ProductController::class, 'byCategory']);
    Route::get('/{slug}', [ProductController::class, 'show']);
});

// Public sitemap routes
Route::prefix('sitemap')->group(function () {
    Route::get('/products', [SitemapController::class, 'apiProducts']);
    Route::get('/categories', [SitemapController::class, 'apiCategories']);
    Route::get('/posts', [SitemapController::class, 'apiPosts']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/revoke-all', [AuthController::class, 'revokeAll']);
    });

    // Upload
    Route::prefix('upload')->group(function () {
        Route::post('/image', [UploadController::class, 'image']);
        Route::post('/images', [UploadController::class, 'images']);
        Route::delete('/image', [UploadController::class, 'delete']);
    });
});

// Admin only routes
Route::middleware(['auth:sanctum', 'ability:admin'])->prefix('admin')->group(function () {
    // Add admin-only API endpoints here if needed
});
