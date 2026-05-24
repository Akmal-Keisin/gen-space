<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AttendanceUser;
use App\Models\Group;
use App\Models\Region;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get schedules that happened in the past
        $pastSchedules = Schedule::where('date', '<=', now()->toDateString())->get();

        foreach ($pastSchedules as $schedule) {
            $attendance = Attendance::create([
                'schedule_id' => $schedule->id,
                'schedule_snapshot' => $schedule->toArray(),
                'date' => $schedule->date,
            ]);

            // Determine users based on manageable
            $usersQuery = User::withoutGlobalScopes();

            $manageableClass = $schedule->manageable_type;
            $manageableId = $schedule->manageable_id;

            if ($manageableClass === Region::class) {
                $usersQuery->whereHas('group.village', function ($q) use ($manageableId) {
                    $q->where('region_id', $manageableId);
                });
            } elseif ($manageableClass === Village::class) {
                $usersQuery->whereHas('group', function ($q) use ($manageableId) {
                    $q->where('village_id', $manageableId);
                });
            } elseif ($manageableClass === Group::class) {
                $usersQuery->where('group_id', $manageableId);
            }

            if (! empty($schedule->user_categories)) {
                $usersQuery->whereIn('category', $schedule->user_categories);
            }

            $users = $usersQuery->get();

            foreach ($users as $user) {
                $statuses = ['early', 'on-time', 'late', 'pending'];
                $status = $statuses[array_rand($statuses)];

                $attendedAt = null;
                if ($status !== 'pending') {
                    $clockIn = Carbon::parse($schedule->date->format('Y-m-d').' '.$schedule->clock_in);
                    if ($status === 'early') {
                        $attendedAt = $clockIn->copy()->subMinutes(rand(1, 60));
                    } elseif ($status === 'on-time') {
                        $attendedAt = $clockIn->copy();
                    } else { // late
                        $attendedAt = $clockIn->copy()->addMinutes(rand(1, 120));
                    }
                }

                AttendanceUser::create([
                    'attendance_id' => $attendance->id,
                    'user_id' => $user->id,
                    'status' => $status,
                    'attended_at' => $attendedAt,
                ]);
            }
        }
    }
}
