<?php

use App\Services\Account\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Landing');

Route::middleware('guest')->group(function () {
    Route::inertia('/login', 'Auth/Login')->name('login');
    Route::inertia('/register', 'Auth/Register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth', App\Http\Middleware\Role::class.':admin'])->group(function () {
    Route::get('/staff', [App\Services\Account\Controllers\StaffController::class, 'index']);
    Route::post('/staff', [App\Services\Account\Controllers\StaffController::class, 'store']);
    Route::delete('/staff/{id}', [App\Services\Account\Controllers\StaffController::class, 'destroy']);
});

Route::middleware(['auth', App\Http\Middleware\Role::class.':resident'])->group(function () {
    Route::post('/verification', [App\Services\Account\Controllers\ResidentController::class, 'upload']);
});

Route::middleware(['auth', App\Http\Middleware\Role::class.':staff'])->group(function () {
    Route::get('/residents', [App\Services\Account\Controllers\ResidentController::class, 'index']);
    Route::get('/residents/{id}/id', [App\Services\Account\Controllers\ResidentController::class, 'showId']);
    Route::post('/residents/{id}/approve', [App\Services\Account\Controllers\ResidentController::class, 'approve']);
    Route::post('/residents/{id}/reject', [App\Services\Account\Controllers\ResidentController::class, 'reject']);
});
