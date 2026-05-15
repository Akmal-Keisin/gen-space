<?php

namespace App\Http\Controllers\Main\UserManagement\User\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserForeignerData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActionUpsertForeignerController extends Controller
{
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'province' => ['nullable', 'string'],
            'regency' => ['nullable', 'string'],
            'region' => ['nullable', 'string'],
            'village' => ['nullable', 'string'],
            'group' => ['nullable', 'string'],
        ]);
        UserForeignerData::updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', __('user_foreigner.messages.upserted'));
    }
}
