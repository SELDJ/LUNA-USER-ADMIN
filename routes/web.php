<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/api/users', [UserController::class, 'index'])->name('api.users.index');
    Route::get('/api/logs', [ActivityLogController::class, 'index'])->name('api.logs.index');
    Route::get('/api/logs/{activityLog}', [ActivityLogController::class, 'show'])->name('api.logs.show');

    Route::middleware('admin')->group(function () {
        Route::get('/api/users/{user}', [UserController::class, 'show'])->name('api.users.show');
        Route::post('/api/users', [UserController::class, 'store'])->name('api.users.store');
        Route::put('/api/users/{user}', [UserController::class, 'update'])->name('api.users.update');
        Route::delete('/api/users/{user}', [UserController::class, 'destroy'])->name('api.users.destroy');
    });
});
