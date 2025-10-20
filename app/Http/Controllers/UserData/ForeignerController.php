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
		$provinces = \App\Models\Province::select('id', 'province')->orderBy('province')->get();
		$regencies = \App\Models\Regency::select('id', 'regency', 'type')->orderBy('regency')->get();
		$regions = \App\Models\Region::select('id', 'name')->orderBy('name')->get();
		$villages = \App\Models\Village::select('id', 'name')->orderBy('name')->get();
		$groups = \App\Models\Group::select('id', 'name')->orderBy('name')->get();

		return Inertia::render('Users/Data/Foreigner', [
			'user' => $user,
			'provinces' => $provinces,
			'regencies' => $regencies,
			'regions' => $regions,
			'villages' => $villages,
			'groups' => $groups,
		]);
	}

	public function upsert(Request $request, User $user): RedirectResponse
	{
		$data = $request->validate([
			'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
			'regency_id' => ['nullable', 'integer', 'exists:regencies,id'],
			'region_id' => ['nullable', 'integer', 'exists:regions,id'],
			'village_id' => ['nullable', 'integer', 'exists:villages,id'],
			'group_id' => ['nullable', 'integer', 'exists:groups,id'],
		]);
		UserForeignerData::updateOrCreate(['user_id' => $user->id], $data);
		return redirect()->route('master-data.users.data', ['user' => $user->id])->with('success', 'Foreigner data saved');
	}
}
