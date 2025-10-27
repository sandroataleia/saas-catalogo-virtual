<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\OrderItemsController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\CustomerController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware(['role:admin'])->group(function () {
       Route::get('/admin/dashboard-stats', [DashboardController::class, 'index']);
       Route::apiResource('categories', CategoryController::class);
       Route::apiResource('products', ProductController::class);
       Route::apiResource('customers', CustomerController::class);
       Route::apiResource('orders', OrderController::class);
       Route::apiResource('order-items', OrderItemsController::class);
    });

    Route::middleware(['role:user|admin'])->group(function () {
        Route::get('/user/profile', function () {
            return response()->json(['message' => 'Bem-vindo ao seu Perfil!']);
        });
    });

    Route::middleware(['role:user|admin'])->group(function () {
        Route::get('/user/profile', function () {
            return response()->json(['message' => 'Bem-vindo ao seu Perfil!']);
        });
    });
});
