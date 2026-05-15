<?php

namespace App\Http\Controllers\Main\Master\Region;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateRegionRequest;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;

class ActionUpdateRegionController extends Controller
{
    public function __invoke(UpdateRegionRequest $request, Region $region): RedirectResponse
    {
        $region->update($request->validated());

        return redirect()->route('master-data.region.index')->with('success', __('region.messages.updated'));
    }
}
