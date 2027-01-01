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
