<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\VillageResource;
use App\Http\Requests\Master\StoreVillageRequest;
use App\Http\Requests\Master\UpdateVillageRequest;
use App\Models\Village;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class VillageController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $villages = Village::when($search, fn($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('MasterData/Village/Index', [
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
        return Inertia::render('MasterData/Village/Create', [
            'can' => [
                'create' => Gate::allows('master-data.village:create'),
            ],
        ]);
    }

    public function store(StoreVillageRequest $request): RedirectResponse
    {
        Village::create($request->validated());
        return redirect()->route('master-data.village.index')->with('success', 'Village created');
    }

    public function edit(Village $village): Response
    {
        return Inertia::render('MasterData/Village/Edit', [
            'village' => new VillageResource($village),
            'can' => [
                'edit' => Gate::allows('master-data.village:edit'),
            ],
        ]);
    }

    public function update(UpdateVillageRequest $request, Village $village): RedirectResponse
    {
        $village->update($request->validated());
        return redirect()->route('master-data.village.index')->with('success', 'Village updated');
    }

    public function destroy(Village $village): RedirectResponse
    {
        $village->delete();
        return redirect()->route('master-data.village.index')->with('success', 'Village deleted');
    }
}
