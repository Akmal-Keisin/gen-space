<?php

use App\Http\Controllers\Security\AdminController;
use App\Http\Controllers\Security\PermissionController;
use App\Http\Controllers\Security\RoleController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Permissions Management
Route::prefix('security/permissions')->name('security.permissions.')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('permission:security.permissions:view');
});

// Roles Management
Route::prefix('security/roles')->name('security.roles.')->group(function () {
    Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('permission:security.roles:view');
    Route::get('create', [RoleController::class, 'create'])->name('create')->middleware('permission:security.roles:create');
    Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('permission:security.roles:create');
    Route::get('{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('permission:security.roles:edit');
    Route::put('{role}', [RoleController::class, 'update'])->name('update')->middleware('permission:security.roles:edit');
    Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('permission:security.roles:delete');
});

// Admin Management
Route::prefix('security/admins')->name('security.admins.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index')->middleware('permission:security.admins:view');
    Route::get('create', [AdminController::class, 'create'])->name('create')->middleware('permission:security.admins:create');
    Route::post('/', [AdminController::class, 'store'])->name('store')->middleware('permission:security.admins:create');
    Route::get('{admin}/edit', [AdminController::class, 'edit'])->name('edit')->middleware('permission:security.admins:edit');
    Route::put('{admin}', [AdminController::class, 'update'])->name('update')->middleware('permission:security.admins:edit');
    Route::get('{admin}', [AdminController::class, 'show'])->name('show')->middleware('permission:security.admins:detail');
    Route::delete('{admin}', [AdminController::class, 'destroy'])->name('destroy')->middleware('permission:security.admins:delete');
});
