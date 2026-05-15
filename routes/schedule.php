<?php

use App\Http\Controllers\Main\Schedule\Template\ActionDeleteScheduleTemplateController;
use App\Http\Controllers\Main\Schedule\Template\ActionStoreScheduleTemplateController;
use App\Http\Controllers\Main\Schedule\Template\ActionUpdateScheduleTemplateController;
use App\Http\Controllers\Main\Schedule\Template\ViewScheduleTemplateController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('schedule/templates')->name('schedule.templates.')->group(function () {
        Route::get('/', [ViewScheduleTemplateController::class, 'index'])->name('index')->middleware('permission:schedule.templates:view');
        Route::get('create', [ViewScheduleTemplateController::class, 'create'])->name('create')->middleware('permission:schedule.templates:create');
        Route::post('/', ActionStoreScheduleTemplateController::class)->name('store')->middleware('permission:schedule.templates:create');
        Route::get('{scheduleTemplate}/edit', [ViewScheduleTemplateController::class, 'edit'])->name('edit')->middleware('permission:schedule.templates:edit');
        Route::put('{scheduleTemplate}', ActionUpdateScheduleTemplateController::class)->name('update')->middleware('permission:schedule.templates:edit');
        Route::get('{scheduleTemplate}', [ViewScheduleTemplateController::class, 'show'])->name('show')->middleware('permission:schedule.templates:detail');
        Route::delete('{scheduleTemplate}', ActionDeleteScheduleTemplateController::class)->name('destroy')->middleware('permission:schedule.templates:delete');
    });
});
