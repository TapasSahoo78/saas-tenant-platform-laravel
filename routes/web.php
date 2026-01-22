<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Modules\Auth\Controllers\AdminAuthController;
use App\Modules\Auth\Controllers\OrgAuthController;
use App\Modules\Organization\Controllers\StaffController;

Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])
            ->name('admin.dashboard');
    });
});

Route::middleware(['web'])->group(function () {

    Route::get('/login', [OrgAuthController::class, 'showLogin'])
        ->name('org.login');

    Route::post('/login', [OrgAuthController::class, 'login'])
        ->name('org.login.submit');

    Route::post('/logout', [OrgAuthController::class, 'logout'])
        ->name('org.logout');

    Route::middleware('auth:org')->group(function () {
        Route::get('/dashboard', [OrgAuthController::class, 'dashboard'])
            ->name('org.dashboard');
    });
});

Route::middleware(['auth:org', 'subscription.active'])->group(function () {
    Route::get('/staff', [StaffController::class, 'index'])->name('org.staff.index');
});

