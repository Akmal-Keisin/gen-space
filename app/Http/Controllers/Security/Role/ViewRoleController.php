<?php

namespace App\Http\Controllers\Security\Role;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class ViewRoleController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $roles = Role::withCount('permissions')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Security/Role/Index', [
            'roles' => RoleResource::collection($roles),
            'can' => [
                'create' => Gate::allows('security.roles:create'),
                'edit' => Gate::allows('security.roles:edit'),
                'delete' => Gate::allows('security.roles:delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        $permissionGroups = Permissions::list();

        return Inertia::render('Security/Role/Create', [
            'permissionGroups' => $permissionGroups,
        ]);
    }

    public function edit(Role $role): Response
    {
        $role->load('permissions');
        $permissionGroups = Permissions::list();

        return Inertia::render('Security/Role/Edit', [
            'role' => new RoleResource($role),
            'permissionGroups' => $permissionGroups,
        ]);
    }
}
