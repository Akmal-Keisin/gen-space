<?php

namespace App\Http\Controllers\Security\Role;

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
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('security.roles.index')->with('success', __('role.messages.updated'));
    }
}
