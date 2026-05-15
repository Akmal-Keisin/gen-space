<?php

namespace App\Http\Controllers\Main\Master\Group;

use App\Http\Controllers\Controller;
use App\Http\Resources\GroupResource;
use App\Models\Group;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewGroupController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $groups = Group::with('village')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Main/Master/Group/Index', [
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
        $villages = Village::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Main/Master/Group/Create', [
            'villages' => $villages,
        ]);
    }

    public function edit(Group $group): Response
    {
        $group->load('village');
        $villages = Village::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Main/Master/Group/Edit', [
            'group' => new GroupResource($group),
            'villages' => $villages,
        ]);
    }
}
