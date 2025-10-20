<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserMarriageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MarriageController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('marriageData');
		return Inertia::render('Users/Data/Marriage', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'status' => ['nullable', 'in:ready_to_marry,not_ready,open_to_guidance'],
			'candidate_criteria' => ['nullable', 'string'],
			'target_marriage_age' => ['nullable', 'integer', 'between:15,80'],
		]);
		UserMarriageData::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Marriage data saved');
	}
}
