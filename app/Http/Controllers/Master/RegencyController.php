<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegencyResource;
use App\Models\Regency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class RegencyController extends Controller
{
	public function index(Request $request): Response
	{
		$search = $request->input('search');

		$regencies = Regency::with('province')
			->when($search, fn($query) => $query->where('regency', 'like', "%{$search}%"))
			->latest('id')
			->paginate(15)
			->withQueryString();
		return Inertia::render('MasterData/Regency/Index', [
			'regencies' => RegencyResource::collection($regencies),
			'can' => [
				'view' => Gate::allows('master-data.regency:view'),
			],
		]);
	}
}
