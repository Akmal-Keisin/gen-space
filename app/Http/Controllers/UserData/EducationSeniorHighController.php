<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserEducationSeniorHigh;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EducationSeniorHighController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('educationSeniorHigh');
		return Inertia::render('Users/Data/EducationSeniorHigh', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'name' => ['nullable', 'string', 'max:255'],
			'address' => ['nullable', 'string', 'max:255'],
			'is_smk' => ['nullable', 'boolean'],
			'smk_major' => ['nullable', 'string', 'max:255'],
			'year_entered' => ['nullable', 'integer', 'between:1950,' . (date('Y') + 1)],
			'status' => ['nullable', 'in:enrolled,graduated,dropped'],
		]);
		// if is_smk is false, ignore smk_major
		if (array_key_exists('is_smk', $data) && !$data['is_smk']) {
			$data['smk_major'] = null;
		}
		UserEducationSeniorHigh::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Senior high education saved');
	}
}
