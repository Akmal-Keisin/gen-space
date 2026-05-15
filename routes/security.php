<?php

use App\Http\Controllers\Security\Admin\ActionDeleteAdminController;
use App\Http\Controllers\Security\Admin\ActionStoreAdminController;
use App\Http\Controllers\Security\Admin\ActionUpdateAdminController;
use App\Http\Controllers\Security\Admin\ViewAdminController;
use App\Http\Controllers\Security\Permission\ViewPermissionController;
use App\Http\Controllers\Security\Role\ActionDeleteRoleController;
use App\Http\Controllers\Security\Role\ActionStoreRoleController;
use App\Http\Controllers\Security\Role\ActionUpdateRoleController;
use App\Http\Controllers\Security\Role\ViewRoleController;
use Illuminate\Support\Facades\Route;

// Permissions Management
Route::prefix('security/permissions')->name('security.permissions.')->group(function () {
    Route::get('/', [ViewPermissionController::class, 'index'])->name('index')->middleware('permission:security.permissions:view');
});

// Roles Management
Route::prefix('security/roles')->name('security.roles.')->group(function () {
    Route::get('/', [ViewRoleController::class, 'index'])->name('index')->middleware('permission:security.roles:view');
    Route::get('create', [ViewRoleController::class, 'create'])->name('create')->middleware('permission:security.roles:create');
    Route::post('/', ActionStoreRoleController::class)->name('store')->middleware('permission:security.roles:create');
    Route::get('{role}/edit', [ViewRoleController::class, 'edit'])->name('edit')->middleware('permission:security.roles:edit');
    Route::put('{role}', ActionUpdateRoleController::class)->name('update')->middleware('permission:security.roles:edit');
    Route::delete('{role}', ActionDeleteRoleController::class)->name('destroy')->middleware('permission:security.roles:delete');
});

// Admin Management
Route::prefix('security/admins')->name('security.admins.')->group(function () {
    Route::get('/', [ViewAdminController::class, 'index'])->name('index')->middleware('permission:security.admins:view');
    Route::get('create', [ViewAdminController::class, 'create'])->name('create')->middleware('permission:security.admins:create');
    Route::post('/', ActionStoreAdminController::class)->name('store')->middleware('permission:security.admins:create');
    Route::get('{admin}/edit', [ViewAdminController::class, 'edit'])->name('edit')->middleware('permission:security.admins:edit');
    Route::put('{admin}', ActionUpdateAdminController::class)->name('update')->middleware('permission:security.admins:edit');
    Route::get('{admin}', [ViewAdminController::class, 'show'])->name('show')->middleware('permission:security.admins:detail');
    Route::delete('{admin}', ActionDeleteAdminController::class)->name('destroy')->middleware('permission:security.admins:delete');
});
