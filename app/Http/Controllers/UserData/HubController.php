<?php

namespace App\Http\Controllers\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class HubController extends Controller
{
	public function index(User $user): Response
	{
		$user->load(['bioData', 'foreignerData', 'educationElementary', 'educationJuniorHigh', 'educationSeniorHigh', 'educationCollege', 'jobData', 'marriageData']);

		$status = [
			'bio' => (bool) $user->bioData,
			'foreigner' => (bool) $user->foreignerData,
			'education_elementary' => (bool) $user->educationElementary,
			'education_junior' => (bool) $user->educationJuniorHigh,
			'education_senior' => (bool) $user->educationSeniorHigh,
			'education_college' => (bool) $user->educationCollege,
			'job' => (bool) $user->jobData,
			'marriage' => (bool) $user->marriageData,
		];

		return Inertia::render('Users/Data/Hub', [
			'user' => $user,
			'status' => $status,
			'can' => [
				'bio' => Gate::allows('master-data.users.bio:edit'),
				'foreigner' => Gate::allows('master-data.users.foreigner:edit'),
				'education_elementary' => Gate::allows('master-data.users.education-elementary:edit'),
				'education_junior' => Gate::allows('master-data.users.education-junior:edit'),
				'education_senior' => Gate::allows('master-data.users.education-senior:edit'),
				'education_college' => Gate::allows('master-data.users.education-college:edit'),
				'job' => Gate::allows('master-data.users.job:edit'),
				'marriage' => Gate::allows('master-data.users.marriage:edit'),
			],
		]);
	}
}
