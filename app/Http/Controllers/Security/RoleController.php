<?php

namespace App\Http\Controllers\Security;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\StoreRoleRequest;
use App\Http\Requests\Security\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $roles = Role::withCount('permissions')
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%"))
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

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        // Sync permissions
        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        return redirect()->route('security.roles.index')->with('success', 'Role created successfully');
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

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();
        $role->update([
            'name' => $data['name'],
        ]);

        // Sync permissions - this will add new ones and remove old ones
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('security.roles.index')->with('success', 'Role updated successfully');
    }

    public function destroy(Role $role): RedirectResponse
    {
        // Prevent deletion of Super Admin role
        if ($role->name === 'Super Admin') {
            return back()->withErrors(['error' => 'Cannot delete Super Admin role']);
        }

        // Remove role from all users (detach)
        $role->users()->detach();

        $role->delete();
        return redirect()->route('security.roles.index')->with('success', 'Role deleted successfully');
    }
}
