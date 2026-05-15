<?php

namespace App\Http\Controllers\Security\Admin;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\UpdateAdminRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class ActionUpdateAdminController extends Controller
{
    public function __invoke(UpdateAdminRequest $request, Admin $admin): RedirectResponse
    {
        // Prevent Super Admin from editing themselves
        if ($admin->id === Auth::id() && $admin->hasRole('Super Admin')) {
            return back()->withErrors(['error' => 'Super Admin cannot edit their own account']);
        }

        $data = $request->validated();
        $transformedData = [
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'is_region_admin' => false,
            'manageable_type' => trim($data['manageable_type']),
            'manageable_id' => null,
            'village_id' => $data['village_id'] ?? null,
            'group_id' => $data['group_id'] ?? null,
            'roles' => $data['roles'] ?? [],
            'password' => trim($data['password'] ?? ''),
        ];

        if ($transformedData['manageable_type'] == ManageableType::REGION['value']) {
            $transformedData['is_region_admin'] = true;
            $transformedData['manageable_id'] = null;
        } elseif ($transformedData['manageable_type'] == ManageableType::VILLAGE['value']) {
            $transformedData['manageable_type'] = $transformedData['manageable_type'];
            $transformedData['manageable_id'] = $transformedData['village_id'];
        } elseif ($transformedData['manageable_type'] == ManageableType::GROUP['value']) {
            $transformedData['manageable_type'] = $transformedData['manageable_type'];
            $transformedData['manageable_id'] = $transformedData['group_id'];
        }

        unset($transformedData['village_id']);
        unset($transformedData['group_id']);

        // password is optional; if not present, don't override
        if (empty($transformedData['password']) && ($admin->password != null && $admin->password != '')) {
            unset($transformedData['password']);
        }

        $admin->update($transformedData);

        // Sync roles - prevent removing Super Admin role from Super Admin
        if ($admin->hasRole('Super Admin') && !in_array(Role::where('name', 'Super Admin')->first()?->id, $data['roles'] ?? [])) {
            return back()->withErrors(['error' => 'Cannot remove Super Admin role from Super Admin']);
        }

        $admin->syncRoles($data['roles'] ?? []);

        return redirect()->route('security.admins.index')->with('success', 'Admin updated successfully');
    }
}
