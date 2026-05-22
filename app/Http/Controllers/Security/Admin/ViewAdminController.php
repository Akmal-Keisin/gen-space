<?php

namespace App\Http\Controllers\Security\Admin;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminResource;
use App\Models\Admin;
use App\Models\Group;
use App\Models\Region;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class ViewAdminController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $admins = Admin::with('roles')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Security/Admin/Index', [
            'admins' => AdminResource::collection($admins),
            'can' => [
                'create' => Gate::allows('security.admin:create'),
                'edit' => Gate::allows('security.admin:edit'),
                'delete' => Gate::allows('security.admin:delete'),
                'detail' => Gate::allows('security.admin:detail'),
            ],
        ]);
    }

    public function create(): Response
    {
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $manageable_types = ManageableType::list();

        return Inertia::render('Security/Admin/Create', [
            'roles' => $roles,
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'manageable_types' => $manageable_types,
        ]);
    }

    public function edit(Admin $admin): Response
    {
        $admin->load('roles');
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $ManageableTypes = ManageableType::list();

        return Inertia::render('Security/Admin/Edit', [
            'admin' => new AdminResource($admin),
            'manageable_types' => $ManageableTypes,
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'roles' => $roles,
        ]);
    }

    public function show(Admin $admin): Response
    {
        $admin->load(['roles', 'manageable']);

        return Inertia::render('Security/Admin/Show', [
            'admin' => new AdminResource($admin),
            'can' => [
                'edit' => Gate::allows('security.admin:edit'),
            ],
        ]);
    }
}
