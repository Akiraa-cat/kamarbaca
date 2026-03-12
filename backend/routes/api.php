<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;


// ── Public Routes ────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);


// Public buku & kategori (bisa diakses tanpa login)
Route::apiResource('categories', CategoryController::class)->only(['index','show']);
Route::apiResource('books',      BookController::class)->only(['index','show']);


// Xendit Webhook (public, tidak butuh auth)
Route::post('/payment/webhook', [PaymentController::class, 'webhook']);

// ── Protected Routes (Butuh Login) ───────────────
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Profile management
    Route::post('/profile',          [ProfileController::class, 'update']);
    Route::post('/profile/password', [ProfileController::class, 'changePassword']);

    // Address management
    Route::apiResource('addresses', AddressController::class);

    Route::apiResource('cart',   CartController::class);
    Route::apiResource('orders', OrderController::class)->only(['index','show','store']);
    Route::post('/payment/create', [PaymentController::class, 'createInvoice']);


    // ── Admin Only ────────────────────────────────
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin/stats', [AdminController::class, 'getStats']);
        Route::apiResource('categories', CategoryController::class)
            ->only(['store','update','destroy']);
        Route::apiResource('books', BookController::class)
            ->only(['store','update','destroy']);
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    });
});
