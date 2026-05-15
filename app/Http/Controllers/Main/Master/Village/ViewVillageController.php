<?php

namespace App\Http\Controllers\Main\Master\Village;

use App\Http\Controllers\Controller;
use App\Http\Resources\VillageResource;
use App\Models\Region;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewVillageController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $villages = Village::with('region')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Main/Master/Village/Index', [
            'villages' => VillageResource::collection($villages),
            'can' => [
                'create' => Gate::allows('master-data.village:create'),
                'edit' => Gate::allows('master-data.village:edit'),
                'delete' => Gate::allows('master-data.village:delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Main/Master/Village/Create', [
            'regions' => Region::orderBy('name')->get(['id', 'name']),
            'can' => [
                'create' => Gate::allows('master-data.village:create'),
            ],
        ]);
    }

    public function edit(Village $village): Response
    {
        return Inertia::render('Main/Master/Village/Edit', [
            'village' => new VillageResource($village),
            'regions' => Region::orderBy('name')->get(['id', 'name']),
            'can' => [
                'edit' => Gate::allows('master-data.village:edit'),
            ],
        ]);
    }
}
