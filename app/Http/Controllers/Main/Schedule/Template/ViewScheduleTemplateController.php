<?php

namespace App\Http\Controllers\Main\Schedule\Template;

use App\Constant\ManageableType;
use App\Http\Controllers\Controller;
use App\Http\Resources\ScheduleTemplateResource;
use App\Models\Group;
use App\Models\Region;
use App\Models\ScheduleTemplate;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewScheduleTemplateController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->input('search');

        $templates = ScheduleTemplate::with('manageable')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Main/Schedule/Template/Index', [
            'templates' => ScheduleTemplateResource::collection($templates),
            'can' => [
                'create' => Gate::allows('schedule.templates:create'),
                'edit' => Gate::allows('schedule.templates:edit'),
                'delete' => Gate::allows('schedule.templates:delete'),
                'detail' => Gate::allows('schedule.templates:detail'),
            ],
        ]);
    }

    public function create(): Response
    {
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $manageable_types = ManageableType::list();

        return Inertia::render('Main/Schedule/Template/Create', [
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'manageable_types' => $manageable_types,
        ]);
    }

    public function edit(ScheduleTemplate $scheduleTemplate): Response
    {
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);
        $manageable_types = ManageableType::list();

        $scoping = [
            'region_id' => null,
            'village_id' => null,
            'group_id' => null,
        ];

        if ($scheduleTemplate->manageable_type === ManageableType::REGION['value']) {
            $scoping['region_id'] = $scheduleTemplate->manageable_id;
        } elseif ($scheduleTemplate->manageable_type === ManageableType::VILLAGE['value']) {
            $village = Village::find($scheduleTemplate->manageable_id);
            $scoping['village_id'] = $village?->id;
            $scoping['region_id'] = $village?->region_id;
        } elseif ($scheduleTemplate->manageable_type === ManageableType::GROUP['value']) {
            $group = Group::with('village')->find($scheduleTemplate->manageable_id);
            $scoping['group_id'] = $group?->id;
            $scoping['village_id'] = $group?->village_id;
            $scoping['region_id'] = $group?->village?->region_id;
        }

        return Inertia::render('Main/Schedule/Template/Edit', [
            'template' => new ScheduleTemplateResource($scheduleTemplate),
            'scoping' => $scoping,
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'manageable_types' => $manageable_types,
        ]);
    }

    public function show(ScheduleTemplate $scheduleTemplate): Response
    {
        $scheduleTemplate->load('manageable');

        return Inertia::render('Main/Schedule/Template/Show', [
            'template' => new ScheduleTemplateResource($scheduleTemplate),
            'can' => [
                'edit' => Gate::allows('schedule.templates:edit'),
            ],
        ]);
    }
}
