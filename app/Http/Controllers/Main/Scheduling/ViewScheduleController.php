<?php

namespace App\Http\Controllers\Main\Scheduling;

use App\Constant\UserCategory;
use App\Http\Controllers\Controller;
use App\Http\Resources\ScheduleResource;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewScheduleController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Schedule::query();

        if ($request->has('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%');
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

    public function create(): Response
    {
        return Inertia::render('Main/Scheduling/Create', [
            'userCategories' => UserCategory::list(),
        ]);
    }

    public function edit(Schedule $schedule): Response
    {
        return Inertia::render('Main/Scheduling/Edit', [
            'schedule' => new ScheduleResource($schedule),
            'userCategories' => UserCategory::list(),
        ]);
    }

    public function show(Schedule $schedule): Response
    {
        return Inertia::render('Main/Scheduling/Show', [
            'schedule' => new ScheduleResource($schedule),
            'can' => [
                'edit' => Gate::allows('scheduling:edit'),
            ],
        ]);
    }
}
