<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/appointments', [AppointmentController::class, 'index']);
Route::get('/availability', [AvailabilityController::class, 'index']);
Route::get('/staff', [AvailabilityController::class, 'staff']);

Route::middleware('auth.token')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::middleware('role:Admin')->group(function (): void {
        Route::get('/users', [AuthController::class, 'users']);
        Route::post('/services', [ServiceController::class, 'store']);
        Route::put('/services/{service}', [ServiceController::class, 'update']);
        Route::delete('/services/{service}', [ServiceController::class, 'destroy']);
    });

    Route::middleware('role:Customer,Admin')->group(function (): void {
        Route::post('/appointments', [AppointmentController::class, 'store']);
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update']);
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);
    });

    Route::middleware('role:Staff/Provider,Admin')->group(function (): void {
        Route::post('/availability', [AvailabilityController::class, 'store']);
        Route::delete('/availability/{availability}', [AvailabilityController::class, 'destroy']);
    });
});
