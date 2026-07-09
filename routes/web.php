<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing pages
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Quote questionnaire submission (homepage form)
Route::post('/quote', [QuoteController::class, 'store'])
    ->middleware('throttle:12,1')
    ->name('quote.store');

/*
|--------------------------------------------------------------------------
| Frank's private lead dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('frank')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/submission/{submission}', [DashboardController::class, 'show'])->name('admin.submission');
        Route::get('/submission/{submission}/file', [DashboardController::class, 'download'])->name('admin.submission.file');
    });
});
