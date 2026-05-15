<?php

namespace App\Http\Controllers\Main\Master\Region;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegionResource;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewRegionController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $regions = Region::when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Main/Master/Region/Index', [
            'regions' => RegionResource::collection($regions),
            'can' => [
                'create' => Gate::allows('master-data.region:create'),
                'edit' => Gate::allows('master-data.region:edit'),
                'delete' => Gate::allows('master-data.region:delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Main/Master/Region/Create', [
            'can' => [
                'create' => Gate::allows('master-data.region:create'),
            ],
        ]);
    }

    public function edit(Region $region): Response
    {
        return Inertia::render('Main/Master/Region/Edit', [
            'region' => new RegionResource($region),
            'can' => [
                'edit' => Gate::allows('master-data.region:edit'),
            ],
        ]);
    }
}
