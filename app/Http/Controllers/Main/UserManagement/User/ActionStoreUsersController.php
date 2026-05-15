<?php

namespace App\Http\Controllers\Main\UserManagement\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ActionStoreUsersController extends Controller
{
    public function __invoke(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = [
            'name' => trim($data['name']),
            'phone_number' => trim($data['phone_number']),
            'category' => trim($data['category']),
            'group_id' => trim($data['group_id']) ?? null,
            'password' => trim($data['password'] ?? ''),
        ];

        // if password is empty, set default password to name in lowercase without space + last 4 digits of phone number
        if (empty($data['password'])) {
            $data['password'] = str_replace(' ', '', strtolower($data['name'])) . substr($data['phone_number'], -4);
        }

        $user = new User($data);
        $user->save();

        // Sync name and phone_number to bio data
        $user->bioData()->create([
            'full_name' => $user->name,
            'phone_number' => $user->phone_number,
        ]);

        return redirect()->route('master-data.users.index')->with('success', __('user.messages.created'));
    }
}
