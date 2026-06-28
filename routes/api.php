<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductCategoryController;
use App\Http\Controllers\Api\MenuItemController;
use App\Http\Controllers\Api\MenuCategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\CafeInfoController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GalleryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ─── Public Routes ───
Route::get('menu-categories', [MenuCategoryController::class, 'index']);
Route::get('menu-items', [MenuItemController::class, 'index']);
Route::get('menu-items/{menuItem}', [MenuItemController::class, 'show']);

Route::get('product-categories', [ProductCategoryController::class, 'index']);
Route::get('product-categories/{productCategory}', [ProductCategoryController::class, 'show']);
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);

Route::get('gallery', [GalleryController::class, 'index']);

Route::get('cafe-info', [CafeInfoController::class, 'show']);

Route::post('contact', [ContactController::class, 'store']);

// ─── Guest Order (no auth) ───
Route::post('orders', [OrderController::class, 'store']);

// ─── Auth ───
Route::post('login', [AuthController::class, 'login']);

// ─── Authenticated (Sanctum) ───
Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Cart
    Route::get('cart', [CartController::class, 'show']);
    Route::post('cart/items', [CartController::class, 'addItem']);
    Route::put('cart/items/{cartItem}', [CartController::class, 'updateItem']);
    Route::delete('cart/items/{cartItem}', [CartController::class, 'removeItem']);
    Route::delete('cart/clear', [CartController::class, 'clear']);

    // Orders (user's own)
    Route::get('orders', [OrderController::class, 'index']);
    Route::get('orders/{order}', [OrderController::class, 'show']);

    // ─── Admin (role:admin) ───
    Route::middleware('role:admin')->group(function () {
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);

        Route::get('contact-messages', [ContactController::class, 'index']);

        Route::put('orders/{order}/status', [OrderController::class, 'updateStatus']);

        Route::get('dashboard/stats', [DashboardController::class, 'stats']);

        Route::put('cafe-info', [CafeInfoController::class, 'update']);
        Route::put('cafe-info/social-media', [CafeInfoController::class, 'updateSocialMedia']);
        Route::put('cafe-info/opening-hours', [CafeInfoController::class, 'updateOpeningHours']);
    });
});
