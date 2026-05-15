<?php

namespace App\Http\Controllers\Main\UserManagement\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ActionUpdateUsersController extends Controller
{
    public function __invoke(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'phone_number' => trim($data['phone_number']),
            'category' => trim($data['category']),
            'group_id' => trim($data['group_id']) ?? null,
            'password' => trim($data['password'] ?? ''),
        ];

        // password is optional; if not present, don't override
        if (empty($data['password']) && ($user->password != null && $user->password != '')) {
            unset($data['password']);
        }

        // if password is empty, set default password to name in lowercase without space + last 4 digits of phone number
        if (empty($data['password']) && ($user->password == null || $user->password == '')) {
            $data['password'] = str_replace(' ', '', strtolower($data['name'])) . substr($data['phone_number'], -4);
        }

        $user->update($data);

        // Sync name and phone_number to bio data
        if ($user->bioData) {
            $user->bioData->update([
                'full_name' => $data['name'],
                'phone_number' => $data['phone_number'],
            ]);
        } else {
            $user->bioData()->create([
                'full_name' => $data['name'],
                'phone_number' => $data['phone_number'],
            ]);
        }

        return redirect()->route('master-data.users.index')->with('success', __('user.messages.updated'));
    }
}
