<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegionResource;
use App\Http\Requests\Master\StoreRegionRequest;
use App\Http\Requests\Master\UpdateRegionRequest;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class RegionController extends Controller
{
    public function index(): Response
    {
        $regions = Region::with(['regency.province'])->latest('id')->paginate(15);
        return Inertia::render('MasterData/Region/Index', [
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
        $provinces = \App\Models\Province::orderBy('province')->get(['id', 'province']);
        $regencies = \App\Models\Regency::with('province')->orderBy('regency')->get();
        return Inertia::render('MasterData/Region/Create', [
            'provinces' => $provinces,
            'regencies' => $regencies,
            'can' => [
                'create' => Gate::allows('master-data.region:create'),
            ],
        ]);
    }

    public function store(StoreRegionRequest $request): RedirectResponse
    {
        Region::create($request->validated());
        return redirect()->route('master-data.region.index')->with('success', 'Region created');
    }

    public function edit(Region $region): Response
    {
        $region->load('regency.province');
        $provinces = \App\Models\Province::orderBy('province')->get(['id', 'province']);
        $regencies = \App\Models\Regency::with('province')->orderBy('regency')->get();
        return Inertia::render('MasterData/Region/Edit', [
            'region' => new RegionResource($region),
            'provinces' => $provinces,
            'regencies' => $regencies,
            'can' => [
                'edit' => Gate::allows('master-data.region:edit'),
            ],
        ]);
    }

    public function update(UpdateRegionRequest $request, Region $region): RedirectResponse
    {
        $region->update($request->validated());
        return redirect()->route('master-data.region.index')->with('success', 'Region updated');
    }

    public function destroy(Region $region): RedirectResponse
    {
        // TODO: Soft delete if used
        $region->delete();
        return redirect()->route('master-data.region.index')->with('success', 'Region deleted');
    }
}
