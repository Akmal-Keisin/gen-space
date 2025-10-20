<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProvinceController extends Controller
{
	public function index(Request $request): Response
	{
		$search = $request->input('search');

		$provinces = Province::query()
			->when($search, fn($query) => $query->where('province', 'like', "%{$search}%"))
			->latest('id')
			->paginate(15)
			->withQueryString();
		return Inertia::render('MasterData/Province/Index', [
			'provinces' => ProvinceResource::collection($provinces),
			'can' => [
				'view' => Gate::allows('master-data.province:view'),
			],
		]);
	}
}
