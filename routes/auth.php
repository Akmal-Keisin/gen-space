<?php

use App\Http\Controllers\Auth\ActionConfirmPasswordController;
use App\Http\Controllers\Auth\ActionLoginController;
use App\Http\Controllers\Auth\ActionLogoutController;
use App\Http\Controllers\Auth\ActionRegisterController;
use App\Http\Controllers\Auth\ActionSendEmailVerificationNotificationController;
use App\Http\Controllers\Auth\ActionSendPasswordResetLinkController;
use App\Http\Controllers\Auth\ActionUpdatePasswordWithResetTokenController;
use App\Http\Controllers\Auth\ActionVerifyEmailController;
use App\Http\Controllers\Auth\ViewAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [ViewAuthController::class, 'register'])
        ->name('register');

    Route::post('register', ActionRegisterController::class);

    Route::get('login', [ViewAuthController::class, 'login'])
        ->name('login');

    Route::post('login', ActionLoginController::class);

    Route::get('forgot-password', [ViewAuthController::class, 'forgotPassword'])
        ->name('password.request');

    Route::post('forgot-password', ActionSendPasswordResetLinkController::class)
        ->name('password.email');

    Route::get('reset-password/{token}', [ViewAuthController::class, 'resetPassword'])
        ->name('password.reset');

    Route::post('reset-password', ActionUpdatePasswordWithResetTokenController::class)
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [ViewAuthController::class, 'verifyEmailPrompt'])
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', ActionVerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', ActionSendEmailVerificationNotificationController::class)
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ViewAuthController::class, 'confirmPassword'])
        ->name('password.confirm');

    Route::post('confirm-password', ActionConfirmPasswordController::class);

    Route::post('logout', ActionLogoutController::class)
        ->name('logout');
});
