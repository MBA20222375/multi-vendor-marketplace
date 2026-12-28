<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\SellerController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::get('/categories', [CatalogController::class, 'categories']);
    Route::get('/stores', [CatalogController::class, 'stores']);
    Route::get('/stores/{store:slug}', [CatalogController::class, 'store']);
    Route::get('/products', [CatalogController::class, 'products']);
    Route::get('/products/{product:slug}', [CatalogController::class, 'product']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order:number}', [OrderController::class, 'show']);

        Route::prefix('seller')->group(function () {
            Route::get('/orders', [SellerController::class, 'orders']);
            Route::patch('/orders/{sellerOrder}', [SellerController::class, 'updateOrderStatus']);
            Route::get('/products', [SellerController::class, 'products']);
            Route::post('/products', [SellerController::class, 'storeProduct']);
        });
    });
});
