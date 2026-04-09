<?php

use App\Http\Controllers\Master\GroupController;
use App\Http\Controllers\Master\ProvinceController;
use App\Http\Controllers\Master\RegencyController;
use App\Http\Controllers\Master\RegionController;
use App\Http\Controllers\Master\VillageController;
use App\Http\Controllers\User\ImportUsersController;
use App\Http\Controllers\User\UsersController;
use App\Http\Controllers\UserData\BioController;
use App\Http\Controllers\UserData\ForeignerController;
use App\Http\Controllers\UserData\HubController;
use App\Http\Controllers\UserData\EducationElementaryController;
use App\Http\Controllers\UserData\EducationJuniorHighController;
use App\Http\Controllers\UserData\EducationSeniorHighController;
use App\Http\Controllers\UserData\EducationCollegeController;
use App\Http\Controllers\UserData\JobController;
use App\Http\Controllers\UserData\MarriageController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['auth', 'verified'],
    'prefix' => 'master-data',
    'as' => 'master-data.',
], function () {
    // // Provinces
    // Route::prefix('province')->name('province.')->group(function () {
    //     Route::get('/', [ProvinceController::class, 'index'])->name('index')->middleware('permission:master-data.province:view');
    // });

    // // Regencies
    // Route::prefix('regency')->name('regency.')->group(function () {
    //     Route::get('/', [RegencyController::class, 'index'])->name('index')->middleware('permission:master-data.regency:view');
    // });

    // // Regions
    // Route::prefix('region')->name('region.')->group(function () {
    //     Route::get('/', [RegionController::class, 'index'])->name('index')->middleware('permission:master-data.region:view');
    //     Route::get('create', [RegionController::class, 'create'])->name('create')->middleware('permission:master-data.region:create');
    //     Route::post('/', [RegionController::class, 'store'])->name('store')->middleware('permission:master-data.region:create');
    //     Route::get('{region}/edit', [RegionController::class, 'edit'])->name('edit')->middleware('permission:master-data.region:edit');
    //     Route::put('{region}', [RegionController::class, 'update'])->name('update')->middleware('permission:master-data.region:edit');
    //     Route::delete('{region}', [RegionController::class, 'destroy'])->name('destroy')->middleware('permission:master-data.region:delete');
    // });

    // Villages
    Route::prefix('village')->name('village.')->group(function () {
        Route::get('/', [VillageController::class, 'index'])->name('index')->middleware('permission:master-data.village:view');
        Route::get('create', [VillageController::class, 'create'])->name('create')->middleware('permission:master-data.village:create');
        Route::post('/', [VillageController::class, 'store'])->name('store')->middleware('permission:master-data.village:create');
        Route::get('{village}/edit', [VillageController::class, 'edit'])->name('edit')->middleware('permission:master-data.village:edit');
        Route::put('{village}', [VillageController::class, 'update'])->name('update')->middleware('permission:master-data.village:edit');
        Route::delete('{village}', [VillageController::class, 'destroy'])->name('destroy')->middleware('permission:master-data.village:delete');
    });

    // Groups
    Route::prefix('group')->name('group.')->group(function () {
        Route::get('/', [GroupController::class, 'index'])->name('index')->middleware('permission:master-data.group:view');
        Route::get('create', [GroupController::class, 'create'])->name('create')->middleware('permission:master-data.group:create');
        Route::post('/', [GroupController::class, 'store'])->name('store')->middleware('permission:master-data.group:create');
        Route::get('{group}/edit', [GroupController::class, 'edit'])->name('edit')->middleware('permission:master-data.group:edit');
        Route::put('{group}', [GroupController::class, 'update'])->name('update')->middleware('permission:master-data.group:edit');
        Route::delete('{group}', [GroupController::class, 'destroy'])->name('destroy')->middleware('permission:master-data.group:delete');
    });

    // Users
    Route::prefix('user')->name('users.')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index')->middleware('permission:master-data.users:view');
        Route::get('create', [UsersController::class, 'create'])->name('create')->middleware('permission:master-data.users:create');
        Route::post('/', [UsersController::class, 'store'])->name('store')->middleware('permission:master-data.users:create');
        Route::get('{user}/edit', [UsersController::class, 'edit'])->name('edit')->middleware('permission:master-data.users:edit');
        Route::put('{user}', [UsersController::class, 'update'])->name('update')->middleware('permission:master-data.users:edit');
        Route::get('{user}', [UsersController::class, 'show'])->name('show')->middleware('permission:master-data.users:detail');
        Route::delete('{user}', [UsersController::class, 'destroy'])->name('destroy')->middleware('permission:master-data.users:delete');

        // Import users
        Route::get('import/template', [ImportUsersController::class, 'downloadTemplate'])->name('import.template')->middleware('permission:master-data.users:create');
        Route::post('import', ImportUsersController::class)->name('import')->middleware('permission:master-data.users:create');

        // User sub-modules hub
        Route::get('{user}/data', [HubController::class, 'index'])->name('data')->middleware('permission:master-data.users:edit');

        // User sub-modules manage
        Route::prefix('{user}/data')->name('data.')->group(function () {
            Route::get('bio', [BioController::class, 'edit'])->name('bio.edit')->middleware('permission:master-data.users.bio:edit');
            Route::match(['post', 'put', 'patch'], 'bio', [BioController::class, 'upsert'])->name('bio.upsert')->middleware('permission:master-data.users.bio:edit');

            Route::get('foreigner', [ForeignerController::class, 'edit'])->name('foreigner.edit')->middleware('permission:master-data.users.foreigner:edit');
            Route::match(['post', 'put', 'patch'], 'foreigner', [ForeignerController::class, 'upsert'])->name('foreigner.upsert')->middleware('permission:master-data.users.foreigner:edit');

            Route::get('education-elementary', [EducationElementaryController::class, 'edit'])->name('education-elementary.edit')->middleware('permission:master-data.users.education-elementary:edit');
            Route::match(['post', 'put', 'patch'], 'education-elementary', [EducationElementaryController::class, 'upsert'])->name('education-elementary.upsert')->middleware('permission:master-data.users.education-elementary:edit');

            Route::get('education-junior', [EducationJuniorHighController::class, 'edit'])->name('education-junior.edit')->middleware('permission:master-data.users.education-junior:edit');
            Route::match(['post', 'put', 'patch'], 'education-junior', [EducationJuniorHighController::class, 'upsert'])->name('education-junior.upsert')->middleware('permission:master-data.users.education-junior:edit');

            Route::get('education-senior', [EducationSeniorHighController::class, 'edit'])->name('education-senior.edit')->middleware('permission:master-data.users.education-senior:edit');
            Route::match(['post', 'put', 'patch'], 'education-senior', [EducationSeniorHighController::class, 'upsert'])->name('education-senior.upsert')->middleware('permission:master-data.users.education-senior:edit');

            Route::get('education-college', [EducationCollegeController::class, 'edit'])->name('education-college.edit')->middleware('permission:master-data.users.education-college:edit');
            Route::match(['post', 'put', 'patch'], 'education-college', [EducationCollegeController::class, 'upsert'])->name('education-college.upsert')->middleware('permission:master-data.users.education-college:edit');

            Route::get('job', [JobController::class, 'edit'])->name('job.edit')->middleware('permission:master-data.users.job:edit');
            Route::match(['post', 'put', 'patch'], 'job', [JobController::class, 'upsert'])->name('job.upsert')->middleware('permission:master-data.users.job:edit');

            Route::get('marriage', [MarriageController::class, 'edit'])->name('marriage.edit')->middleware('permission:master-data.users.marriage:edit');
            Route::match(['post', 'put', 'patch'], 'marriage', [MarriageController::class, 'upsert'])->name('marriage.upsert')->middleware('permission:master-data.users.marriage:edit');
        });
    });
});
