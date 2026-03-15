<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\GatewayController;

Route::post("/login", [AuthController::class, "login"]);

Route::middleware(['auth:sanctum'])->group(function () {

    Route::middleware(['auth:sanctum','role:ADMIN'])->group(function () {
        Route::get('/gateways', [GatewayController::class, 'index']);
        Route::patch('/gateways/{id}/toggle', [GatewayController::class, 'toggle']);
        Route::patch('/gateways/{id}/priority', [GatewayController::class, 'updatePriority']);
    });

    Route::middleware('role:USER,ADMIN')->group(function () {
        Route::post('/purchase', [PurchaseController::class, 'purchase']);
    });

    Route::middleware('role:USER,ADMIN,MANAGER,FINANCE')->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    });

    Route::middleware('role:ADMIN,MANAGER,FINANCE')->group(function () {
        Route::apiResource('products', ProductController::class);
        Route::get('/clients', [ClientController::class, 'index']);
        Route::get('/clients/{id}', [ClientController::class, 'show']);
    });

    Route::middleware('role:ADMIN,MANAGER')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    Route::middleware('role:ADMIN,FINANCE')->group(function () {
        Route::post('/transactions/{id}/refund', [TransactionController::class, 'refund']);
    });

});