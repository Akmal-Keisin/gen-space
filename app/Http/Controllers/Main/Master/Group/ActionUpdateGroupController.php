<?php

namespace App\Http\Controllers\Main\Master\Group;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateGroupRequest;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;

class ActionUpdateGroupController extends Controller
{
    public function __invoke(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->validated());

        return redirect()->route('master-data.group.index')->with('success', __('group.messages.updated'));
    }
}
