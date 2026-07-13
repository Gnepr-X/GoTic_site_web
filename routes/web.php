<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteRequestController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\RealisationController as AdminRealisationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/devis', [QuoteRequestController::class, 'store'])->name('quote.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [\App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [\App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('services', AdminServiceController::class)->except(['show']);
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::resource('realisations', AdminRealisationController::class)->except(['show']);

    Route::get('quotes', [AdminQuoteRequestController::class, 'index'])->name('quotes.index');
    Route::get('quotes/{quote}', [AdminQuoteRequestController::class, 'show'])->name('quotes.show');
    Route::patch('quotes/{quote}/status', [AdminQuoteRequestController::class, 'updateStatus'])->name('quotes.status');
    Route::delete('quotes/{quote}', [AdminQuoteRequestController::class, 'destroy'])->name('quotes.destroy');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});