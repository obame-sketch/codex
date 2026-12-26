<?php

use App\Http\Controllers\Admin\AdminTaskController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::get('profile', [AuthController::class, 'profile']);
    Route::patch('profile', [AuthController::class, 'updateProfile']);

    Route::get('dashboard', DashboardController::class);
    Route::apiResource('tasks', TaskController::class);

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('users', [AdminUserController::class, 'index']);
        Route::patch('users/{user}/role', [AdminUserController::class, 'updateRole']);
        Route::get('tasks', [AdminTaskController::class, 'index']);
    });
});
