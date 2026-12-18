<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ItemRequestController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\SupplierController;
use Illuminate\Support\Facades\Route;

Route::post('login', [ApiAuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [ApiAuthController::class, 'me'])->name('api.me');
    Route::post('logout', [ApiAuthController::class, 'logout'])->name('api.logout');

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('categories', CategoryController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('locations', LocationController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('suppliers', SupplierController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('items', ItemController::class)->only(['store', 'update', 'destroy']);

        Route::post('item-requests/{item_request}/approve', [ItemRequestController::class, 'approve'])->name('api.item-requests.approve');
        Route::post('item-requests/{item_request}/reject', [ItemRequestController::class, 'reject'])->name('api.item-requests.reject');
    });

    Route::apiResource('categories', CategoryController::class)->only(['index', 'show']);
    Route::apiResource('locations', LocationController::class)->only(['index', 'show']);
    Route::apiResource('suppliers', SupplierController::class)->only(['index', 'show']);
    Route::apiResource('items', ItemController::class)->only(['index', 'show']);

    Route::get('stock-movements', [StockMovementController::class, 'index'])->name('api.stock-movements.index');
    Route::post('stock-movements', [StockMovementController::class, 'store'])->name('api.stock-movements.store');

    Route::get('item-requests', [ItemRequestController::class, 'index'])->name('api.item-requests.index');
    Route::post('item-requests', [ItemRequestController::class, 'store'])->name('api.item-requests.store');
    Route::get('item-requests/{item_request}', [ItemRequestController::class, 'show'])->name('api.item-requests.show');
});
