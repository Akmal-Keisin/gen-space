<?php

use App\Http\Controllers\MasterData\Group\GroupViewController;
use App\Http\Controllers\MasterData\Region\RegionViewController;
use App\Http\Controllers\MasterData\User\UserViewController;
use App\Http\Controllers\MasterData\Village\VillageViewController;
use App\Models\Village;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::group([
    'middleware' => ['auth', 'verified'],
    'prefix' => 'master-data',
    'as' => 'master-data.',
], function () {
    Route::get('region', [RegionViewController::class, 'index'])->name('region.index');

    Route::get('village', [VillageViewController::class, 'index'])->name('village.index');

    Route::get('group', [GroupViewController::class, 'index'])->name('group.index');

    Route::get('user', [UserViewController::class, 'index'])->name('users.index');
});
