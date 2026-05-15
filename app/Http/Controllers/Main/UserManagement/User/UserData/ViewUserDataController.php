<?php

namespace App\Http\Controllers\Main\UserManagement\User\UserData;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewUserDataController extends Controller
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

        return Inertia::render('Main/UserManagement/User/UserData/Hub', [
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

    public function bio(User $user): Response
    {
        $user->load('bioData');

        return Inertia::render('Main/UserManagement/User/UserData/Bio', ['user' => $user]);
    }

    public function foreigner(User $user): Response
    {
        $user->load('foreignerData');

        return Inertia::render('Main/UserManagement/User/UserData/Foreigner', ['user' => $user]);
    }

    public function educationElementary(User $user): Response
    {
        $user->load('educationElementary');

        return Inertia::render('Main/UserManagement/User/UserData/EducationElementary', ['user' => $user]);
    }

    public function educationJuniorHigh(User $user): Response
    {
        $user->load('educationJuniorHigh');

        return Inertia::render('Main/UserManagement/User/UserData/EducationJuniorHigh', ['user' => $user]);
    }

    public function educationSeniorHigh(User $user): Response
    {
        $user->load('educationSeniorHigh');

        return Inertia::render('Main/UserManagement/User/UserData/EducationSeniorHigh', ['user' => $user]);
    }

    public function educationCollege(User $user): Response
    {
        $user->load('educationCollege');

        return Inertia::render('Main/UserManagement/User/UserData/EducationCollege', ['user' => $user]);
    }

    public function job(User $user): Response
    {
        $user->load('jobData');

        return Inertia::render('Main/UserManagement/User/UserData/Job', ['user' => $user]);
    }

    public function marriage(User $user): Response
    {
        $user->load('marriageData');

        return Inertia::render('Main/UserManagement/User/UserData/Marriage', ['user' => $user]);
    }
}
