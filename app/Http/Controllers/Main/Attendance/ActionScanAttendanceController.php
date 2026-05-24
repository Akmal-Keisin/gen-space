<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceUser;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActionScanAttendanceController extends Controller
{
    public function __invoke(Request $request, Attendance $attendance): JsonResponse
    {
        $request->validate([
            'uuid' => ['required', 'string'],
        ]);

        // 1. Find user by UUID
        $user = User::withoutGlobalScopes()->where('uuid', $request->uuid)->first();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'code'   => 'user_not_found',
            ], 422);
        }

        // 2. Check if user is assigned to this attendance session
        $attendanceUser = AttendanceUser::where('attendance_id', $attendance->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $attendanceUser) {
            return response()->json([
                'status' => 'error',
                'code'   => 'out_of_scope',
            ], 422);
        }

        // 3. Check if already attended
        if ($attendanceUser->attended_at !== null) {
            return response()->json([
                'status' => 'error',
                'code'   => 'already_attended',
            ], 422);
        }

        // 4. Calculate status based on clock_in
        $snapshot = $attendance->schedule_snapshot;
        $clockIn = $snapshot['clock_in'] ?? null;
        $status = 'pending';

        if ($clockIn) {
            $now = Carbon::now();
            $clockInTime = Carbon::createFromFormat('H:i', $clockIn)->setDate($now->year, $now->month, $now->day);
            
            // Compare down to the minute
            $nowMinute = $now->format('H:i');
            $clockInMinute = $clockInTime->format('H:i');

            if ($nowMinute < $clockInMinute) {
                $status = 'early';
            } elseif ($nowMinute === $clockInMinute) {
                $status = 'on-time';
            } else {
                $status = 'late';
            }
        }

        // 5. Update attendance record
        $attendanceUser->update([
            'status' => $status,
            'attended_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'name'   => $user->name,
            'attendance_status' => $status,
        ]);
    }
}
