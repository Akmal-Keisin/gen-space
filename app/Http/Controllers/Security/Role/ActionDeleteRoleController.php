<?php

namespace App\Http\Controllers\Security\Role;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;

class ActionDeleteRoleController extends Controller
{
    public function __invoke(Role $role): RedirectResponse
    {
        // Prevent deletion of Super Admin role
        if ($role->name === 'Super Admin') {
            return back()->withErrors(['error' => 'Cannot delete Super Admin role']);
        }

        // Remove role from all users (detach)
        $role->users()->detach();

        $role->delete();

        return redirect()->route('security.roles.index')->with('success', __('role.messages.deleted'));
    }
}
