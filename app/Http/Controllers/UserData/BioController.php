<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserBioData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BioController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('bioData');
		return Inertia::render('Users/Data/Bio', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'profile_photo_path' => ['nullable', 'string', 'max:2048'],
			'full_name' => ['nullable', 'string', 'max:255'],
			'nickname' => ['nullable', 'string', 'max:255'],
			'birth_city' => ['nullable', 'string', 'max:255'],
			'date_of_birth' => ['nullable', 'date'],
			'gender' => ['nullable', 'in:male,female'],
			'talent' => ['nullable', 'string'],
			'interests' => ['nullable', 'string'],
			'father_name' => ['nullable', 'string', 'max:255'],
			'father_phone' => ['nullable', 'string', 'max:255'],
			'mother_name' => ['nullable', 'string', 'max:255'],
			'mother_phone' => ['nullable', 'string', 'max:255'],
		]);

		UserBioData::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Bio data saved');
	}
}
