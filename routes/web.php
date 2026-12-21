<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/getCurrencies', [DashboardController::class, 'getCurrencies'])
    ->name('currencies');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard',
        [DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__ . '/settings.php';
