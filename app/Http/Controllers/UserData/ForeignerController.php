<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserForeignerData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ForeignerController extends Controller
{
    public function edit(User $user): Response
    {
        $user->load('foreignerData');

        return Inertia::render('Users/Data/Foreigner', [
            'user' => $user,
        ]);
    }

    public function upsert(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'province' => ['nullable', 'string'],
            'regency' => ['nullable', 'string'],
            'region' => ['nullable', 'string'],
            'village' => ['nullable', 'string'],
            'group' => ['nullable', 'string'],
        ]);
        UserForeignerData::updateOrCreate(['user_id' => $user->id], $data);
        return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Foreigner data saved');
    }
}
