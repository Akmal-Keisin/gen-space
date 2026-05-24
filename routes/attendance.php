<?php

use App\Http\Controllers\Main\Attendance\ActionScanAttendanceController;
use App\Http\Controllers\Main\Attendance\ActionStoreAttendanceController;
use App\Http\Controllers\Main\Attendance\ViewAttendanceController;
use App\Http\Controllers\Main\Attendance\ViewAttendanceDashboardController;
use App\Http\Controllers\Main\Attendance\ViewAttendanceScannerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('dashboard', [ViewAttendanceDashboardController::class, 'index'])->name('dashboard.index')->middleware('permission:attendance.dashboard:view');
        Route::get('/', [ViewAttendanceController::class, 'index'])->name('index')->middleware('permission:attendance:view');
        Route::get('create', [ViewAttendanceController::class, 'create'])->name('create')->middleware('permission:attendance:create');
        Route::post('/', ActionStoreAttendanceController::class)->name('store')->middleware('permission:attendance:create');
        Route::get('{attendance}/scan', ViewAttendanceScannerController::class)->name('scan')->middleware('permission:attendance:scan');
        Route::post('{attendance}/scan', ActionScanAttendanceController::class)->name('scan.store')->middleware('permission:attendance:scan');
        Route::get('{attendance}', [ViewAttendanceController::class, 'show'])->name('show')->middleware('permission:attendance:detail');
    });
});
