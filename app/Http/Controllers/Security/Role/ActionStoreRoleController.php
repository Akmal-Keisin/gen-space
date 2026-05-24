<?php

namespace App\Http\Controllers\Security\Role;

use App\Constant\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\StoreRoleRequest;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;

class ActionStoreRoleController extends Controller
{
    public function __invoke(StoreRoleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        // Sync permissions
        if (! empty($data['permissions'])) {
            $filteredPermissions = Permissions::filterByViewPolicy($data['permissions']);
            $role->syncPermissions($filteredPermissions);
        }

        return redirect()->route('security.roles.index')->with('success', __('role.messages.created'));
    }
}
