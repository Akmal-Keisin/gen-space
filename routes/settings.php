<?php

use App\Http\Controllers\Settings\AdminController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\PermissionController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\RoleController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('settings/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('appearance');

    // Permissions Management
    Route::prefix('settings/permissions')->name('settings.permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('permission:settings.permissions:view');
    });

    // Roles Management
    Route::prefix('settings/roles')->name('settings.roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('permission:settings.roles:view');
        Route::get('create', [RoleController::class, 'create'])->name('create')->middleware('permission:settings.roles:create');
        Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('permission:settings.roles:create');
        Route::get('{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('permission:settings.roles:edit');
        Route::put('{role}', [RoleController::class, 'update'])->name('update')->middleware('permission:settings.roles:edit');
        Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('permission:settings.roles:delete');
    });

    // Admin Management
    Route::prefix('settings/admins')->name('settings.admins.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index')->middleware('permission:admin-management:view');
        Route::get('create', [AdminController::class, 'create'])->name('create')->middleware('permission:admin-management:create');
        Route::post('/', [AdminController::class, 'store'])->name('store')->middleware('permission:admin-management:create');
        Route::get('{admin}/edit', [AdminController::class, 'edit'])->name('edit')->middleware('permission:admin-management:edit');
        Route::put('{admin}', [AdminController::class, 'update'])->name('update')->middleware('permission:admin-management:edit');
        Route::get('{admin}', [AdminController::class, 'show'])->name('show')->middleware('permission:admin-management:detail');
        Route::delete('{admin}', [AdminController::class, 'destroy'])->name('destroy')->middleware('permission:admin-management:delete');
    });
});
