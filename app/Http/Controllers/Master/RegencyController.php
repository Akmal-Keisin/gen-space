<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegencyResource;
use App\Models\Regency;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class RegencyController extends Controller
{
	public function index(): Response
	{
		$regencies = Regency::with('province')->latest('id')->paginate(15);
		return Inertia::render('MasterData/Regency/Index', [
			'regencies' => RegencyResource::collection($regencies),
			'can' => [
				'view' => Gate::allows('master-data.regency:view'),
			],
		]);
	}
}
