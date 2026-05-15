<?php

namespace App\Http\Controllers\Main\Master\Region;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ActionDeleteRegionController extends Controller
{
    public function __invoke(Region $region): RedirectResponse
    {
        Gate::authorize('master-data.region:delete');

        $region->delete();

        return redirect()->route('master-data.region.index')->with('success', __('region.messages.deleted'));
    }
}
