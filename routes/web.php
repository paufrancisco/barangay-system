<?php

use App\Http\Middleware\Role;
use App\Services\Account\Controllers\AuthController;
use App\Services\Account\Controllers\ResidentController;
use App\Services\Account\Controllers\StaffController;
use App\Services\Announcement\Controllers\AnnouncementController;
use App\Services\Blotter\Controllers\BlotterController;
use App\Services\Contact\Controllers\ContactController;
use App\Services\Document\Controllers\DocumentController;
use App\Services\Document\Controllers\FeeController;
use App\Services\Log\Controllers\LogController;
use App\Services\Report\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnnouncementController::class, 'landing']);
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:3,1,contact');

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

Route::middleware(['auth', Role::class.':admin'])->group(function () {
    Route::get('/staff', [StaffController::class, 'index']);
    Route::post('/staff', [StaffController::class, 'store']);
    Route::delete('/staff/{id}', [StaffController::class, 'destroy']);
    Route::get('/fees', [FeeController::class, 'index']);
    Route::post('/fees', [FeeController::class, 'store']);
    Route::get('/logs', [LogController::class, 'index']);
    Route::get('/reports', [ReportController::class, 'index']);
});

Route::middleware(['auth', Role::class.':resident'])->group(function () {
    Route::post('/verification', [ResidentController::class, 'upload']);
});

Route::middleware(['auth', Role::class.':staff'])->group(function () {
    Route::get('/residents', [ResidentController::class, 'index']);
    Route::get('/residents/{id}/id', [ResidentController::class, 'showId']);
    Route::post('/residents/{id}/approve', [ResidentController::class, 'approve']);
    Route::post('/residents/{id}/reject', [ResidentController::class, 'reject']);
});

Route::controller(DocumentController::class)->middleware('auth')->group(function () {
    Route::get('/gcash/qr', 'qr');
    Route::middleware(Role::class.':resident')->group(function () {
        Route::get('/requests', 'mine');
        Route::post('/requests', 'store');
        Route::post('/requests/{id}/pay', 'pay');
    });
    Route::middleware(Role::class.':staff')->group(function () {
        Route::get('/documents', 'index');
        Route::post('/documents/{id}/{action}', 'act');
        Route::get('/documents/{id}/receipt', 'receipt');
        Route::get('/gcash', 'gcash');
        Route::post('/gcash', 'saveQr');
    });
});

Route::controller(BlotterController::class)->middleware('auth')->group(function () {
    Route::middleware(Role::class.':resident')->group(function () {
        Route::get('/blotter', 'mine');
        Route::post('/blotter', 'store');
    });
    Route::middleware(Role::class.':staff')->group(function () {
        Route::get('/blotter-cases', 'index');
        Route::post('/blotter-cases/{id}', 'update');
    });
});

Route::controller(AnnouncementController::class)->middleware(['auth', Role::class.':staff'])->group(function () {
    Route::get('/announcements', 'index');
    Route::post('/announcements', 'store');
    Route::delete('/announcements/{id}', 'destroy');
});

Route::controller(ContactController::class)->middleware(['auth', Role::class.':staff'])->group(function () {
    Route::get('/messages', 'index');
    Route::post('/messages/{id}/read', 'read');
});
