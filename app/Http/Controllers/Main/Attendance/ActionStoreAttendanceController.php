<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceUser;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActionStoreAttendanceController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
        ]);

        // 1. Ensure attendance session doesn't already exist for this schedule
        $exists = Attendance::where('schedule_id', $request->schedule_id)->exists();
        if ($exists) {
            return back()->with('error', 'Attendance session already exists for this schedule.');
        }

        $schedule = Schedule::findOrFail($request->schedule_id);

        // 2. Create the Attendance session
        $attendance = Attendance::create([
            'schedule_id' => $schedule->id,
            'schedule_snapshot' => $schedule->toArray(),
            'date' => now()->toDateString(),
        ]);

        // 3. Find eligible users
        $query = User::withoutGlobalScopes()->with('group.village');

        if ($schedule->manageable_type && $schedule->manageable_id) {
            if ($schedule->manageable_type === 'region') {
                $query->whereHas('group.village', fn ($q) => $q->where('region_id', $schedule->manageable_id));
            } elseif ($schedule->manageable_type === 'village') {
                $query->whereHas('group', fn ($q) => $q->where('village_id', $schedule->manageable_id));
            } elseif ($schedule->manageable_type === 'group') {
                $query->where('group_id', $schedule->manageable_id);
            }
        }

        if (! empty($schedule->user_categories)) {
            $query->whereIn('category', $schedule->user_categories);
        }

        $users = $query->get();

        // 4. Batch insert pre-assigned attendees
        $attendanceUsersData = $users->map(function ($user) use ($attendance) {
            return [
                'attendance_id' => $attendance->id,
                'user_id' => $user->id,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Use chunks to avoid too many prepared statement placeholders
        foreach (array_chunk($attendanceUsersData, 500) as $chunk) {
            AttendanceUser::insert($chunk);
        }

        return redirect()->route('attendance.scan', $attendance->id)
            ->with('success', 'Attendance session opened successfully.');
    }
}
