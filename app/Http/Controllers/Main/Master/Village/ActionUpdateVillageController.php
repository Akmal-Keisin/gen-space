<?php

namespace App\Http\Controllers\Main\Master\Village;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateVillageRequest;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;

class ActionUpdateVillageController extends Controller
{
    public function __invoke(UpdateVillageRequest $request, Village $village): RedirectResponse
    {
        $village->update($request->validated());

        return redirect()->route('master-data.village.index')->with('success', __('village.messages.updated'));
    }
}
