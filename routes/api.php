<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\TenantMiddleware;

// Health check - NO tenant required
Route::get('/health', fn() => ['status' => 'ok']);

// Admin - NO tenant required  
Route::get('/admin/all-users', function () {
    $users = \App\Models\User::withoutTenantScope()->get();
    return response()->json($users);
});

// Tenant-protected routes
Route::middleware(TenantMiddleware::class)->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('orders', OrderController::class);
});

