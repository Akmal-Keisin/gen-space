<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use App\Http\Requests\Master\StoreGroupRequest;
use App\Http\Requests\Master\UpdateGroupRequest;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class GroupController extends Controller
{
    public function index(): Response
    {
        $groups = Group::with('village')->latest('id')->paginate(15);
        return Inertia::render('MasterData/Group/Index', [
            'groups' => GroupResource::collection($groups),
            'can' => [
                'create' => Gate::allows('master-data.group:create'),
                'edit' => Gate::allows('master-data.group:edit'),
                'delete' => Gate::allows('master-data.group:delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        $provinces = \App\Models\Province::orderBy('province')->get(['id', 'province']);
        $regencies = \App\Models\Regency::orderBy('regency')->get(['id', 'regency', 'province_id']);
        $regions = \App\Models\Region::orderBy('name')->get(['id', 'name', 'regency_id']);
        $villages = \App\Models\Village::orderBy('name')->get(['id', 'name', 'region_id']);
        return Inertia::render('MasterData/Group/Create', [
            'provinces' => $provinces,
            'regencies' => $regencies,
            'regions' => $regions,
            'villages' => $villages,
        ]);
    }

    public function store(StoreGroupRequest $request): RedirectResponse
    {
        Group::create($request->validated());
        return redirect()->route('master-data.group.index')->with('success', 'Group created');
    }

    public function edit(Group $group): Response
    {
        $group->load('village.region.regency.province');
        $provinces = \App\Models\Province::orderBy('province')->get(['id', 'province']);
        $regencies = \App\Models\Regency::orderBy('regency')->get(['id', 'regency', 'province_id']);
        $regions = \App\Models\Region::orderBy('name')->get(['id', 'name', 'regency_id']);
        $villages = \App\Models\Village::orderBy('name')->get(['id', 'name', 'region_id']);
        return Inertia::render('MasterData/Group/Edit', [
            'group' => new GroupResource($group),
            'provinces' => $provinces,
            'regencies' => $regencies,
            'regions' => $regions,
            'villages' => $villages,
        ]);
    }

    public function update(UpdateGroupRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->validated());
        return redirect()->route('master-data.group.index')->with('success', 'Group updated');
    }

    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();
        return redirect()->route('master-data.group.index')->with('success', 'Group deleted');
    }
}
