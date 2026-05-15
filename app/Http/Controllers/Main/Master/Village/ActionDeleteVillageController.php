<?php

namespace App\Http\Controllers\Main\Master\Village;

use App\Http\Controllers\Controller;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;

class ActionDeleteVillageController extends Controller
{
    public function __invoke(Village $village): RedirectResponse
    {
        $village->delete();

        return redirect()->route('master-data.village.index')->with('success', __('village.messages.deleted'));
    }
}
