<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactEnquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DemoRequestController;
use App\Http\Controllers\Admin\EmailLogController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\LeadFollowUpController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\WebsiteSettingsController;
use App\Services\Settings\WebsiteSettings;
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

Route::middleware(['auth', 'admin', 'auth.session'])->group(function (): void {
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

    Route::prefix('leads')->name('leads.')->group(function (): void {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::post('/', [LeadController::class, 'store'])->name('store');
        Route::get('/export', [LeadController::class, 'export'])->name('export');
        Route::get('/follow-ups', [LeadFollowUpController::class, 'index'])->name('follow-ups.index');
        Route::get('/convert/{type}/{id}', [LeadController::class, 'preflight'])
            ->whereIn('type', ['enquiry', 'demo'])->whereNumber('id')->name('preflight');
        Route::post('/convert/{type}/{id}', [LeadController::class, 'convert'])
            ->whereIn('type', ['enquiry', 'demo'])->whereNumber('id')->name('convert');
        Route::get('/{id}', [LeadController::class, 'show'])->whereNumber('id')->name('show');
        Route::get('/{lead}/edit', [LeadController::class, 'edit'])->whereNumber('lead')->name('edit');
        Route::patch('/{lead}', [LeadController::class, 'update'])->whereNumber('lead')->name('update');
        Route::patch('/{lead}/status', [LeadController::class, 'status'])->whereNumber('lead')->name('status');
        Route::delete('/{lead}', [LeadController::class, 'archive'])->whereNumber('lead')->name('archive');
        Route::patch('/{id}/restore', [LeadController::class, 'restore'])->whereNumber('id')->name('restore');
        Route::post('/{lead}/follow-ups', [LeadFollowUpController::class, 'store'])->whereNumber('lead')->name('follow-ups.store');
        Route::patch('/{lead}/follow-ups/{followUp}', [LeadFollowUpController::class, 'update'])
            ->whereNumber(['lead', 'followUp'])->name('follow-ups.update');
    });

    Route::prefix('products')->name('products.')->group(function (): void {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::patch('/{product}', [ProductController::class, 'update'])->name('update');
        Route::patch('/{product}/publication', [ProductController::class, 'publication'])->name('publication');
    });

    Route::get('/settings', [WebsiteSettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings/{section}', [WebsiteSettingsController::class, 'update'])
        ->whereIn('section', array_keys(WebsiteSettings::SECTIONS))->name('settings.update');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
        ->whereNumber('activityLog')->name('activity-logs.show');

    Route::get('/email-logs', [EmailLogController::class, 'index'])->name('email-logs.index');
    Route::patch('/email-logs/{emailNotification}/retry', [EmailLogController::class, 'retry'])
        ->whereNumber('emailNotification')->name('email-logs.retry');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'password'])->middleware('throttle:10,1,admin-password')->name('profile.password');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
