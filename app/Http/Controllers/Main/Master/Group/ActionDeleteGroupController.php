<?php

namespace App\Http\Controllers\Main\Master\Group;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;

class ActionDeleteGroupController extends Controller
{
    public function __invoke(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()->route('master-data.group.index')->with('success', __('group.messages.deleted'));
    }
}
