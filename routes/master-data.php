<?php

use App\Http\Controllers\Main\Master\Group\ActionDeleteGroupController;
use App\Http\Controllers\Main\Master\Group\ActionStoreGroupController;
use App\Http\Controllers\Main\Master\Group\ActionUpdateGroupController;
use App\Http\Controllers\Main\Master\Group\ViewGroupController;
use App\Http\Controllers\Main\Master\Region\ActionDeleteRegionController;
use App\Http\Controllers\Main\Master\Region\ActionStoreRegionController;
use App\Http\Controllers\Main\Master\Region\ActionUpdateRegionController;
use App\Http\Controllers\Main\Master\Region\ViewRegionController;
use App\Http\Controllers\Main\Master\Village\ActionDeleteVillageController;
use App\Http\Controllers\Main\Master\Village\ActionStoreVillageController;
use App\Http\Controllers\Main\Master\Village\ActionUpdateVillageController;
use App\Http\Controllers\Main\Master\Village\ViewVillageController;
use App\Http\Controllers\Main\UserManagement\User\ActionDestroyUsersController;
use App\Http\Controllers\Main\UserManagement\User\ActionImportUsersController;
use App\Http\Controllers\Main\UserManagement\User\ActionStoreUsersController;
use App\Http\Controllers\Main\UserManagement\User\ActionUpdateUsersController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertBioController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertEducationCollegeController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertEducationElementaryController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertEducationJuniorHighController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertEducationSeniorHighController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertForeignerController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertJobController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ActionUpsertMarriageController;
use App\Http\Controllers\Main\UserManagement\User\UserData\ViewUserDataController;
use App\Http\Controllers\Main\UserManagement\User\ViewUsersController;
use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => ['auth', 'verified'],
    'prefix' => 'master-data',
    'as' => 'master-data.',
], function () {
    // Regions
    Route::prefix('region')->name('region.')->group(function () {
        Route::get('/', [ViewRegionController::class, 'index'])->name('index')->middleware('permission:master-data.region:view');
        Route::get('create', [ViewRegionController::class, 'create'])->name('create')->middleware('permission:master-data.region:create');
        Route::post('/', ActionStoreRegionController::class)->name('store')->middleware('permission:master-data.region:create');
        Route::get('{region}/edit', [ViewRegionController::class, 'edit'])->name('edit')->middleware('permission:master-data.region:edit');
        Route::put('{region}', ActionUpdateRegionController::class)->name('update')->middleware('permission:master-data.region:edit');
        Route::delete('{region}', ActionDeleteRegionController::class)->name('destroy')->middleware('permission:master-data.region:delete');
    });

    // Villages
    Route::prefix('village')->name('village.')->group(function () {
        Route::get('/', [ViewVillageController::class, 'index'])->name('index')->middleware('permission:master-data.village:view');
        Route::get('create', [ViewVillageController::class, 'create'])->name('create')->middleware('permission:master-data.village:create');
        Route::post('/', ActionStoreVillageController::class)->name('store')->middleware('permission:master-data.village:create');
        Route::get('{village}/edit', [ViewVillageController::class, 'edit'])->name('edit')->middleware('permission:master-data.village:edit');
        Route::put('{village}', ActionUpdateVillageController::class)->name('update')->middleware('permission:master-data.village:edit');
        Route::delete('{village}', ActionDeleteVillageController::class)->name('destroy')->middleware('permission:master-data.village:delete');
    });

    // Groups
    Route::prefix('group')->name('group.')->group(function () {
        Route::get('/', [ViewGroupController::class, 'index'])->name('index')->middleware('permission:master-data.group:view');
        Route::get('create', [ViewGroupController::class, 'create'])->name('create')->middleware('permission:master-data.group:create');
        Route::post('/', ActionStoreGroupController::class)->name('store')->middleware('permission:master-data.group:create');
        Route::get('{group}/edit', [ViewGroupController::class, 'edit'])->name('edit')->middleware('permission:master-data.group:edit');
        Route::put('{group}', ActionUpdateGroupController::class)->name('update')->middleware('permission:master-data.group:edit');
        Route::delete('{group}', ActionDeleteGroupController::class)->name('destroy')->middleware('permission:master-data.group:delete');
    });

    // Users
    Route::prefix('user')->name('users.')->group(function () {
        Route::get('/', [ViewUsersController::class, 'index'])->name('index')->middleware('permission:master-data.users:view');
        Route::get('create', [ViewUsersController::class, 'create'])->name('create')->middleware('permission:master-data.users:create');
        Route::post('/', ActionStoreUsersController::class)->name('store')->middleware('permission:master-data.users:create');
        Route::get('{user}/edit', [ViewUsersController::class, 'edit'])->name('edit')->middleware('permission:master-data.users:edit');
        Route::put('{user}', ActionUpdateUsersController::class)->name('update')->middleware('permission:master-data.users:edit');
        Route::get('{user}', [ViewUsersController::class, 'show'])->name('show')->middleware('permission:master-data.users:detail');
        Route::delete('{user}', ActionDestroyUsersController::class)->name('destroy')->middleware('permission:master-data.users:delete');

        // Import users
        Route::get('import/template', [ViewUsersController::class, 'downloadTemplate'])->name('import.template')->middleware('permission:master-data.users:create');
        Route::post('import', ActionImportUsersController::class)->name('import')->middleware('permission:master-data.users:create');

        // User sub-modules hub
        Route::get('{user}/data', [ViewUserDataController::class, 'index'])->name('data')->middleware('permission:master-data.users:edit');

        // User sub-modules manage
        Route::prefix('{user}/data')->name('data.')->group(function () {
            Route::get('bio', [ViewUserDataController::class, 'bio'])->name('bio.edit')->middleware('permission:master-data.users.bio:edit');
            Route::match(['post', 'put', 'patch'], 'bio', ActionUpsertBioController::class)->name('bio.upsert')->middleware('permission:master-data.users.bio:edit');

            Route::get('foreigner', [ViewUserDataController::class, 'foreigner'])->name('foreigner.edit')->middleware('permission:master-data.users.foreigner:edit');
            Route::match(['post', 'put', 'patch'], 'foreigner', ActionUpsertForeignerController::class)->name('foreigner.upsert')->middleware('permission:master-data.users.foreigner:edit');

            Route::get('education-elementary', [ViewUserDataController::class, 'educationElementary'])->name('education-elementary.edit')->middleware('permission:master-data.users.education-elementary:edit');
            Route::match(['post', 'put', 'patch'], 'education-elementary', ActionUpsertEducationElementaryController::class)->name('education-elementary.upsert')->middleware('permission:master-data.users.education-elementary:edit');

            Route::get('education-junior', [ViewUserDataController::class, 'educationJuniorHigh'])->name('education-junior.edit')->middleware('permission:master-data.users.education-junior:edit');
            Route::match(['post', 'put', 'patch'], 'education-junior', ActionUpsertEducationJuniorHighController::class)->name('education-junior.upsert')->middleware('permission:master-data.users.education-junior:edit');

            Route::get('education-senior', [ViewUserDataController::class, 'educationSeniorHigh'])->name('education-senior.edit')->middleware('permission:master-data.users.education-senior:edit');
            Route::match(['post', 'put', 'patch'], 'education-senior', ActionUpsertEducationSeniorHighController::class)->name('education-senior.upsert')->middleware('permission:master-data.users.education-senior:edit');

            Route::get('education-college', [ViewUserDataController::class, 'educationCollege'])->name('education-college.edit')->middleware('permission:master-data.users.education-college:edit');
            Route::match(['post', 'put', 'patch'], 'education-college', ActionUpsertEducationCollegeController::class)->name('education-college.upsert')->middleware('permission:master-data.users.education-college:edit');

            Route::get('job', [ViewUserDataController::class, 'job'])->name('job.edit')->middleware('permission:master-data.users.job:edit');
            Route::match(['post', 'put', 'patch'], 'job', ActionUpsertJobController::class)->name('job.upsert')->middleware('permission:master-data.users.job:edit');

            Route::get('marriage', [ViewUserDataController::class, 'marriage'])->name('marriage.edit')->middleware('permission:master-data.users.marriage:edit');
            Route::match(['post', 'put', 'patch'], 'marriage', ActionUpsertMarriageController::class)->name('marriage.upsert')->middleware('permission:master-data.users.marriage:edit');
        });
    });
});
