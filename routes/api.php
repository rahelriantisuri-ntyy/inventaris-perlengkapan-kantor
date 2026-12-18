<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ItemRequestController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\SupplierController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('login', [ApiAuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [ApiAuthController::class, 'me'])->name('me');
        Route::post('logout', [ApiAuthController::class, 'logout'])->name('logout');

        Route::middleware('role:admin')->group(function () {
            Route::apiResource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('locations', LocationController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('suppliers', SupplierController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('items', ItemController::class)->only(['store', 'update', 'destroy']);

            Route::post('item-requests/{item_request}/approve', [ItemRequestController::class, 'approve'])->name('item-requests.approve');
            Route::post('item-requests/{item_request}/reject', [ItemRequestController::class, 'reject'])->name('item-requests.reject');
        });

        Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
        Route::apiResource('locations', LocationController::class)->only(['index', 'show']);
        Route::apiResource('suppliers', SupplierController::class)->only(['index', 'show']);
        Route::apiResource('items', ItemController::class)->only(['index', 'show']);

        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
        Route::post('stock-movements', [StockMovementController::class, 'store'])->name('stock-movements.store');

        Route::get('item-requests', [ItemRequestController::class, 'index'])->name('item-requests.index');
        Route::post('item-requests', [ItemRequestController::class, 'store'])->name('item-requests.store');
        Route::get('item-requests/{item_request}', [ItemRequestController::class, 'show'])->name('item-requests.show');
    });
});
