<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\UserEducationCollege;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EducationCollegeController extends Controller
{
	public function edit(User $user): Response
	{
		$user->load('educationCollege');
		return Inertia::render('Users/Data/EducationCollege', ['user' => $user]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'name' => ['nullable', 'string', 'max:255'],
			'faculty' => ['nullable', 'string', 'max:255'],
			'study_program' => ['nullable', 'string', 'max:255'],
			'year_entered' => ['nullable', 'integer', 'between:1950,' . (date('Y') + 1)],
			'semester' => ['nullable', 'integer', 'min:1'],
			'status' => ['nullable', 'in:enrolled,leave,graduated,dropped'],
		]);
		UserEducationCollege::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'College education saved');
	}
}
