<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserJobData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JobController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('jobData');
		return Inertia::render('Users/Data/Job', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'employment_status' => ['nullable', 'in:working,open_to_work,not_working'],
			'employment_type' => ['nullable', 'in:full_time,freelance,part_time,contract,volunteer,internship'],
			'job_title' => ['nullable', 'string', 'max:255'],
			'address' => ['nullable', 'string', 'max:255'],
		]);
		UserJobData::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Job data saved');
	}
}
