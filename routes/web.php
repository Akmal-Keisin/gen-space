<?php

use App\Http\Controllers\ViewDashboardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', ViewDashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/auth.php';
require __DIR__.'/settings.php';
require __DIR__.'/security.php';
require __DIR__.'/master-data.php';
require __DIR__.'/scheduling.php';
require __DIR__.'/attendance.php';
