<?php

use App\Http\Controllers\Settings\Password\ActionUpdatePasswordController;
use App\Http\Controllers\Settings\Password\ViewPasswordController;
use App\Http\Controllers\Settings\Profile\ActionDestroyProfileController;
use App\Http\Controllers\Settings\Profile\ActionUpdateProfileController;
use App\Http\Controllers\Settings\Profile\ViewProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ViewProfileController::class, 'index'])->name('profile.edit');
    Route::patch('settings/profile', ActionUpdateProfileController::class)->name('profile.update');
    Route::delete('settings/profile', ActionDestroyProfileController::class)->name('profile.destroy');

    Route::get('settings/password', [ViewPasswordController::class, 'index'])->name('password.edit');
    Route::put('settings/password', ActionUpdatePasswordController::class)->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('Settings/Appearance/Index');
    })->name('appearance');
});
