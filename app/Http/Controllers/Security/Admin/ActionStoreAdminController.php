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
        $transformedData = [
            'name' => trim($data['name']),
            'username' => trim($data['username']),
            'is_region_admin' => false,
            'manageable_type' => trim($data['manageable_type']),
            'manageable_id' => null,
            'password' => trim($data['password']),
        ];

        if ($transformedData['manageable_type'] == ManageableType::REGION['value']) {
            $transformedData['is_region_admin'] = true;
            $transformedData['manageable_id'] = $data['region_id'];
        } elseif ($transformedData['manageable_type'] == ManageableType::VILLAGE['value']) {
            $transformedData['manageable_id'] = $data['village_id'];
        } elseif ($transformedData['manageable_type'] == ManageableType::GROUP['value']) {
            $transformedData['manageable_id'] = $data['group_id'];
        }

        $admin = new Admin($transformedData);
        $admin->save();

        // Sync roles
        if (! empty($data['roles'])) {
            $admin->syncRoles($data['roles']);
        }

        return redirect()->route('security.admins.index')->with('success', __('admin.messages.created'));
    }
}
