<?php

use App\Services\Account\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Services\Announcement\Controllers\AnnouncementController::class, 'landing']);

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

Route::controller(App\Services\Document\Controllers\DocumentController::class)->middleware('auth')->group(function () {
    Route::get('/gcash/qr', 'qr');
    Route::middleware(App\Http\Middleware\Role::class.':resident')->group(function () {
        Route::get('/requests', 'mine');
        Route::post('/requests', 'store');
        Route::post('/requests/{id}/pay', 'pay');
    });
    Route::middleware(App\Http\Middleware\Role::class.':staff')->group(function () {
        Route::get('/documents', 'index');
        Route::post('/documents/{id}/{action}', 'act');
        Route::get('/documents/{id}/receipt', 'receipt');
        Route::get('/gcash', 'gcash');
        Route::post('/gcash', 'saveQr');
    });
});

Route::controller(App\Services\Blotter\Controllers\BlotterController::class)->middleware('auth')->group(function () {
    Route::middleware(App\Http\Middleware\Role::class.':resident')->group(function () {
        Route::get('/blotter', 'mine');
        Route::post('/blotter', 'store');
    });
    Route::middleware(App\Http\Middleware\Role::class.':staff')->group(function () {
        Route::get('/blotter-cases', 'index');
        Route::post('/blotter-cases/{id}', 'update');
    });
});

Route::controller(App\Services\Announcement\Controllers\AnnouncementController::class)->middleware(['auth', App\Http\Middleware\Role::class.':staff'])->group(function () {
    Route::get('/announcements', 'index');
    Route::post('/announcements', 'store');
    Route::delete('/announcements/{id}', 'destroy');
});
