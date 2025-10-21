<?php

namespace App\Http\Controllers\Settings;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreRoleRequest;
use App\Http\Requests\Settings\UpdateRoleRequest;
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

		return Inertia::render('Settings/Role/Index', [
			'roles' => RoleResource::collection($roles),
			'can' => [
				'create' => Gate::allows('settings.roles:create'),
				'edit' => Gate::allows('settings.roles:edit'),
				'delete' => Gate::allows('settings.roles:delete'),
			],
		]);
	}

	public function create(): Response
	{
		$permissionGroups = Permissions::list();

		return Inertia::render('Settings/Role/Create', [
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

		return redirect()->route('settings.roles.index')->with('success', 'Role created successfully');
	}

	public function edit(Role $role): Response
	{
		$role->load('permissions');
		$permissionGroups = Permissions::list();

		return Inertia::render('Settings/Role/Edit', [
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

		return redirect()->route('settings.roles.index')->with('success', 'Role updated successfully');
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
		return redirect()->route('settings.roles.index')->with('success', 'Role deleted successfully');
	}
}
