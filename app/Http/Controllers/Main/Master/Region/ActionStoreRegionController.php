<?php

namespace App\Http\Controllers\Main\Master\Region;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreRegionRequest;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;

class ActionStoreRegionController extends Controller
{
    public function __invoke(StoreRegionRequest $request): RedirectResponse
    {
        Region::create($request->validated());

        return redirect()->route('master-data.region.index')->with('success', __('region.messages.created'));
    }
}
