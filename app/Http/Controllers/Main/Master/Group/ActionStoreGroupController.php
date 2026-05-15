<?php

namespace App\Http\Controllers\Main\Master\Group;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreGroupRequest;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;

class ActionStoreGroupController extends Controller
{
    public function __invoke(StoreGroupRequest $request): RedirectResponse
    {
        Group::create($request->validated());

        return redirect()->route('master-data.group.index')->with('success', __('group.messages.created'));
    }
}
