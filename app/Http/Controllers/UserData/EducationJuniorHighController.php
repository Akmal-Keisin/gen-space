<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserEducationJuniorHigh;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EducationJuniorHighController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('educationJuniorHigh');
		return Inertia::render('Users/Data/EducationJuniorHigh', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'name' => ['nullable', 'string', 'max:255'],
			'address' => ['nullable', 'string', 'max:255'],
			'year_entered' => ['nullable', 'integer', 'between:1950,' . (date('Y') + 1)],
		]);
		UserEducationJuniorHigh::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Junior high education saved');
	}
}
