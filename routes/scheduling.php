<?php

use App\Http\Controllers\Main\Scheduling\ActionDeleteScheduleController;
use App\Http\Controllers\Main\Scheduling\ActionScanAttendanceController;
use App\Http\Controllers\Main\Scheduling\ActionStoreScheduleController;
use App\Http\Controllers\Main\Scheduling\ActionUpdateScheduleController;
use App\Http\Controllers\Main\Scheduling\ViewScannerController;
use App\Http\Controllers\Main\Scheduling\ViewScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('scheduling')->name('scheduling.')->group(function () {
        Route::get('/', [ViewScheduleController::class, 'index'])->name('index')->middleware('permission:scheduling:view');
        Route::get('create', [ViewScheduleController::class, 'create'])->name('create')->middleware('permission:scheduling:create');
        Route::post('/', ActionStoreScheduleController::class)->name('store')->middleware('permission:scheduling:create');
        Route::get('{schedule}/edit', [ViewScheduleController::class, 'edit'])->name('edit')->middleware('permission:scheduling:edit');
        Route::put('{schedule}', ActionUpdateScheduleController::class)->name('update')->middleware('permission:scheduling:edit');
        Route::get('{schedule}', [ViewScheduleController::class, 'show'])->name('show')->middleware('permission:scheduling:detail');
        Route::delete('{schedule}', ActionDeleteScheduleController::class)->name('destroy')->middleware('permission:scheduling:delete');
    });
});
