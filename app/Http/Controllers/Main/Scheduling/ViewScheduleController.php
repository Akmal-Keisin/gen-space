<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Constant\ManageableType;
use App\Constant\UserCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\ScheduleResource;
use App\Models\Group;
use App\Models\Region;
use App\Models\Schedule;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Schedule::with('manageable');

        if ($request->has('search')) {
            $query->where('name', 'ilike', '%'.$request->search.'%');
        }

        $schedules = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('Main/Scheduling/Index', [
            'schedules' => ScheduleResource::collection($schedules),
            'filters' => $request->only(['search']),
            'can' => [
                'create' => Gate::allows('scheduling:create'),
                'edit' => Gate::allows('scheduling:edit'),
                'delete' => Gate::allows('scheduling:delete'),
                'detail' => Gate::allows('scheduling:detail'),
            ],
        ]);
    }

    public function events(Request $request)
    {
        $admin = $request->user();
        
        // Scope events to the authenticated admin
        $schedules = Schedule::forAdmin($admin)->get();
        
        $events = $schedules->map(function ($schedule) {
            return [
                'id' => (string) $schedule->id,
                'title' => $schedule->name,
                'start' => $schedule->date->format('Y-m-d') . ' ' . substr($schedule->clock_in, 0, 5),
                'end' => $schedule->date->format('Y-m-d') . ' ' . substr($schedule->clock_out, 0, 5),
                'calendarId' => $schedule->manageable_type ?? 'default',
            ];
        });

        return response()->json($events);
    }

    public function create(): Response
    {
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);

        return Inertia::render('Main/Scheduling/Create', [
            'userCategories' => UserCategory::list(),
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'manageableTypes' => ManageableType::list(),
        ]);
    }

    public function edit(Schedule $schedule): Response
    {
        $regions = Region::orderBy('name')->get(['id', 'name']);
        $villages = Village::orderBy('name')->get(['id', 'name', 'region_id']);
        $groups = Group::orderBy('name')->get(['id', 'name', 'village_id']);

        $scoping = [
            'region_id' => null,
            'village_id' => null,
            'group_id' => null,
        ];

        if ($schedule->manageable_type === ManageableType::REGION['value']) {
            $scoping['region_id'] = $schedule->manageable_id;
        } elseif ($schedule->manageable_type === ManageableType::VILLAGE['value']) {
            $village = Village::find($schedule->manageable_id);
            $scoping['village_id'] = $village?->id;
            $scoping['region_id'] = $village?->region_id;
        } elseif ($schedule->manageable_type === ManageableType::GROUP['value']) {
            $group = Group::with('village')->find($schedule->manageable_id);
            $scoping['group_id'] = $group?->id;
            $scoping['village_id'] = $group?->village_id;
            $scoping['region_id'] = $group?->village?->region_id;
        }

        return Inertia::render('Main/Scheduling/Edit', [
            'schedule' => new ScheduleResource($schedule),
            'userCategories' => UserCategory::list(),
            'scoping' => $scoping,
            'regions' => $regions,
            'villages' => $villages,
            'groups' => $groups,
            'manageableTypes' => ManageableType::list(),
        ]);
    }

    public function show(Schedule $schedule): Response
    {
        $schedule->load('manageable');

        return Inertia::render('Main/Scheduling/Show', [
            'schedule' => new ScheduleResource($schedule),
            'can' => [
                'edit' => Gate::allows('scheduling:edit'),
            ],
        ]);
    }
}
