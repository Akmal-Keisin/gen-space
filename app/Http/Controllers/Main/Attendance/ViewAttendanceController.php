<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ViewAttendanceController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Attendance::query();

        // Optional search logic could go here (e.g. searching by schedule_snapshot->name)

        $attendances = $query->latest()->paginate(10)->withQueryString();

        return Inertia::render('Main/Attendance/Index', [
            'attendances' => AttendanceResource::collection($attendances),
            'filters' => $request->only(['search']),
            'can' => [
                'create' => Gate::allows('attendance:create'),
                'delete' => Gate::allows('attendance:delete'),
                'detail' => Gate::allows('attendance:detail'),
                'scan' => Gate::allows('attendance:scan'),
            ],
        ]);
    }

    public function create(): Response
    {
        // Only get schedules that DO NOT have an attendance session yet
        $schedules = Schedule::whereDoesntHave('attendances')->latest()->get(['id', 'name', 'date', 'clock_in', 'clock_out']);

        return Inertia::render('Main/Attendance/Create', [
            'schedules' => $schedules,
        ]);
    }

    public function show(Attendance $attendance): Response
    {
        $attendance->load(['attendanceUsers.user.group']);

        return Inertia::render('Main/Attendance/Show', [
            'attendance' => new AttendanceResource($attendance),
            'can' => [
                'scan' => Gate::allows('attendance:scan'),
            ],
        ]);
    }
}
