<?php

namespace App\Http\Controllers\Main\Master\Village;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreVillageRequest;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;

class ActionStoreVillageController extends Controller
{
    public function __invoke(StoreVillageRequest $request): RedirectResponse
    {
        Village::create($request->validated());

        return redirect()->route('master-data.village.index')->with('success', __('village.messages.created'));
    }
}
