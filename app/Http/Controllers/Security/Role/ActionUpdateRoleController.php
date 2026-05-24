<?php

namespace App\Http\Controllers\Security\Role;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;

class ActionUpdateRoleController extends Controller
{
    public function __invoke(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $data = $request->validated();
        $role->update([
            'name' => $data['name'],
        ]);

        // Sync permissions - this will add new ones and remove old ones
        $permissions = $data['permissions'] ?? [];
        $filteredPermissions = Permissions::filterByViewPolicy($permissions);
        $role->syncPermissions($filteredPermissions);

        return redirect()->route('security.roles.index')->with('success', __('role.messages.updated'));
    }
}
