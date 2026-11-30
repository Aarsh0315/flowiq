<?php

use App\Http\Controllers\Web\CompanyController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('products.show');

Route::get('/about', [CompanyController::class, 'about'])->name('about.index');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact.index');
Route::post('/contact', [CompanyController::class, 'storeContact'])
    ->middleware('throttle:contact-submissions')
    ->name('contact.store');
Route::get('/book-demo', [ProductController::class, 'bookDemo'])->name('demo.show');
Route::post('/book-demo', [ProductController::class, 'storeDemo'])
    ->middleware('throttle:demo-submissions')
    ->name('demo.store');

Route::get('/legal/{slug}', [CompanyController::class, 'legal'])
    ->where('slug', '[a-z0-9-]+')
    ->name('legal.show');

Route::get('/sitemap.xml', [CompanyController::class, 'sitemap'])->name('sitemap');
