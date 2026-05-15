<?php

namespace App\Http\Controllers\Security\Admin;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Security\StoreAdminRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;

class ActionStoreAdminController extends Controller
{
    public function __invoke(StoreAdminRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'is_region_admin' => false,
            'manageable_type' => trim($data['manageable_type']),
            'manageable_id' => null,
            'village_id' => $data['village_id'] ?? null,
            'group_id' => $data['group_id'] ?? null,
            'roles' => $data['roles'] ?? [],
            'password' => trim($data['password']),
        ];

        if ($data['manageable_type'] == ManageableType::REGION['value']) {
            $data['is_region_admin'] = true;
            $data['manageable_id'] = null;
        } elseif ($data['manageable_type'] == ManageableType::VILLAGE['value']) {
            $data['manageable_type'] = $data['manageable_type'];
            $data['manageable_id'] = $data['village_id'];
        } elseif ($data['manageable_type'] == ManageableType::GROUP['value']) {
            $data['manageable_type'] = $data['manageable_type'];
            $data['manageable_id'] = $data['group_id'];
        }

        unset($data['village_id']);
        unset($data['group_id']);

        $admin = new Admin($data);
        $admin->save();

        // Sync roles
        if (!empty($data['roles'])) {
            $admin->syncRoles($data['roles']);
        }

        return redirect()->route('security.admins.index')->with('success', 'Admin created successfully');
    }
}
