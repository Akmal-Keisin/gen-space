<?php

namespace App\Http\Controllers\Main\UserManagement\User\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserEducationElementary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActionUpsertEducationElementaryController extends Controller
{
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'year_entered' => ['nullable', 'integer', 'between:1950,' . (date('Y') + 1)],
        ]);
        UserEducationElementary::updateOrCreate(['user_id' => $user->id], $data);
        return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', __('user_education.elementary.messages.upserted'));
    }
}
