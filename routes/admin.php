<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DemoRequestController;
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

    // Phase F2: Contact Enquiries Management
    Route::prefix('enquiries')->name('enquiries.')->group(function (): void {
        Route::get('/', [ContactEnquiryController::class, 'index'])->name('index');
        Route::get('/export', [ContactEnquiryController::class, 'export'])->name('export');
        Route::get('/{id}', [ContactEnquiryController::class, 'show'])->whereNumber('id')->name('show');
        Route::patch('/{id}/status', [ContactEnquiryController::class, 'updateStatus'])->whereNumber('id')->name('update-status');
        Route::patch('/{id}/notes', [ContactEnquiryController::class, 'updateNotes'])->whereNumber('id')->name('update-notes');
        Route::patch('/{id}/read', [ContactEnquiryController::class, 'toggleRead'])->whereNumber('id')->name('toggle-read');
        Route::delete('/{id}', [ContactEnquiryController::class, 'archive'])->whereNumber('id')->name('archive');
        Route::patch('/{id}/restore', [ContactEnquiryController::class, 'restore'])->whereNumber('id')->name('restore');
    });

    // Phase F3: Demo Requests Management
    Route::prefix('demo-requests')->name('demo-requests.')->group(function (): void {
        Route::get('/', [DemoRequestController::class, 'index'])->name('index');
        Route::get('/export', [DemoRequestController::class, 'export'])->name('export');
        Route::get('/{id}', [DemoRequestController::class, 'show'])->whereNumber('id')->name('show');
        Route::patch('/{id}/status', [DemoRequestController::class, 'updateStatus'])->whereNumber('id')->name('update-status');
        Route::patch('/{id}/schedule', [DemoRequestController::class, 'updateSchedule'])->whereNumber('id')->name('update-schedule');
        Route::patch('/{id}/notes', [DemoRequestController::class, 'updateNotes'])->whereNumber('id')->name('update-notes');
        Route::patch('/{id}/read', [DemoRequestController::class, 'toggleRead'])->whereNumber('id')->name('toggle-read');
        Route::delete('/{id}', [DemoRequestController::class, 'archive'])->whereNumber('id')->name('archive');
        Route::patch('/{id}/restore', [DemoRequestController::class, 'restore'])->whereNumber('id')->name('restore');
    });

    // Unfinished Sidebar Modules (Coming Soon)
    Route::get('/{module}', [DashboardController::class, 'module'])
        ->whereIn('module', [
            'leads',
            'products',
            'settings',
            'activity-logs',
            'profile',
        ])
        ->name('modules.show');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
