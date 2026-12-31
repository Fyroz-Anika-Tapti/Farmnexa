<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomeApiController;
use App\Http\Controllers\Api\StorefrontApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\CustomerApiController;

Route::get('/home', [HomeApiController::class, 'index']);
Route::get('/categories', [StorefrontApiController::class, 'categories']);
Route::get('/products', [StorefrontApiController::class, 'products']);
Route::get('/products/{product}', [StorefrontApiController::class, 'show']);

Route::post('/register', [OrderApiController::class, 'register']);
Route::post('/login', [OrderApiController::class, 'login']);
Route::post('/checkout', [OrderApiController::class, 'checkout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [OrderApiController::class, 'logout']);
    Route::get('/profile', [CustomerApiController::class, 'profile']);
    Route::patch('/profile', [CustomerApiController::class, 'updateProfile']);
    Route::get('/wishlist', [CustomerApiController::class, 'wishlist']);
    Route::post('/wishlist', [CustomerApiController::class, 'addWishlist']);
    Route::delete('/wishlist/{productId}', [CustomerApiController::class, 'removeWishlist']);
    Route::get('/orders', [OrderApiController::class, 'myOrders']);
    Route::get('/orders/{salesInvoice}', [OrderApiController::class, 'show']);
    Route::patch('/orders/{salesInvoice}/status', [OrderApiController::class, 'updateStatus']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
