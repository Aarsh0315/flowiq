<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FlowIQ Admin Panel Routes (/admin)
|--------------------------------------------------------------------------
|
| No public registration routes are exposed. Administrator accounts are
| provisioned exclusively via `php artisan admin:create`.
|
*/

Route::middleware('admin.guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/{module}', [DashboardController::class, 'module'])
        ->whereIn('module', [
            'enquiries',
            'demo-requests',
            'leads',
            'products',
            'settings',
            'activity-logs',
            'profile',
        ])
        ->name('modules.show');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
