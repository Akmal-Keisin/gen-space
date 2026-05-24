<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Region;
use App\Models\Village;
use App\Models\Group;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\AttendanceUser;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Get KPI Statistics for Dashboard
     */
    public function getKpiStats(Admin $admin): array
    {
        // 1. Total Members in scope (handled by UserScope)
        $totalMembers = User::count();

        // 2. Active/Upcoming Schedules in scope
        $activeSchedules = Schedule::forAdmin($admin)
            ->where('date', '>=', now()->toDateString())
            ->count();

        // 3. Today's Attendance Rate
        $todayAttendances = Attendance::forAdmin($admin)
            ->whereDate('date', today())
            ->get();

        if ($todayAttendances->isNotEmpty()) {
            $totalUsers = 0;
            $attendedUsers = 0;

            foreach ($todayAttendances as $att) {
                $stats = AttendanceUser::where('attendance_id', $att->id)
                    ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status IN ('early', 'on-time', 'late') THEN 1 ELSE 0 END) as attended")
                    ->first();

                if ($stats) {
                    $totalUsers += $stats->total;
                    $attendedUsers += $stats->attended;
                }
            }

            $attendanceRate = $totalUsers > 0 ? round(($attendedUsers / $totalUsers) * 100, 1) : 0;
        } else {
            // Fallback: Overall historical attendance rate to avoid showing 0
            $stats = AttendanceUser::forAdmin($admin)
                ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status IN ('early', 'on-time', 'late') THEN 1 ELSE 0 END) as attended")
                ->first();

            $attendanceRate = ($stats && $stats->total > 0) ? round(($stats->attended / $stats->total) * 100, 1) : 0;
        }

        // 4. Geographic Unit Counts depending on Admin level
        $geoCounts = [];
        if ($admin->hasRole('Super Admin')) {
            $geoCounts = [
                'regions' => Region::count(),
                'villages' => Village::count(),
                'groups' => Group::count(),
            ];
        } elseif ($admin->manageable_type === 'region') {
            $geoCounts = [
                'villages' => Village::count(),
                'groups' => Group::count(),
            ];
        } elseif ($admin->manageable_type === 'village') {
            $geoCounts = [
                'groups' => Group::count(),
            ];
        }

        // 5. Admin geographical context name
        $scopeLabel = __('Super Admin');
        if ($admin->manageable) {
            $scopeLabel = $admin->manageable->name;
        }

        return [
            'total_members' => $totalMembers,
            'active_schedules' => $activeSchedules,
            'attendance_rate' => $attendanceRate,
            'geo_counts' => $geoCounts,
            'scope_label' => $scopeLabel,
        ];
    }

    /**
     * Get Monthly Attendance Chart Data (last 6 months)
     */
    public function getMonthlyAttendanceChart(Admin $admin): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = now()->subMonths($i);
        }

        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();

        // Query attendance user counts grouped by month and status
        $attendanceUsers = AttendanceUser::forAdmin($admin)
            ->join('attendances', 'attendance_users.attendance_id', '=', 'attendances.id')
            ->where('attendances.date', '>=', $sixMonthsAgo->toDateString())
            ->selectRaw("TO_CHAR(attendances.date, 'YYYY-MM') as month_key, status, COUNT(*) as count")
            ->groupBy('month_key', 'status')
            ->get();

        $labels = [];
        $monthKeys = [];
        foreach ($months as $index => $month) {
            $monthKeys[$month->format('Y-m')] = $index;
            $labels[] = $month->translatedFormat('M Y');
        }

        $datasets = [
            'early' => array_fill(0, 6, 0),
            'on_time' => array_fill(0, 6, 0),
            'late' => array_fill(0, 6, 0),
            'pending' => array_fill(0, 6, 0),
        ];

        foreach ($attendanceUsers as $au) {
            $monthKey = $au->month_key;
            if (isset($monthKeys[$monthKey])) {
                $index = $monthKeys[$monthKey];
                // Map status database values to dataset keys
                $statusKey = $au->status === 'on-time' ? 'on_time' : $au->status;
                if (isset($datasets[$statusKey])) {
                    $datasets[$statusKey][$index] = (int) $au->count;
                }
            }
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => __('Early'),
                    'backgroundColor' => '#10B981', // Tailwind emerald-500 (Primary Theme Shade)
                    'data' => $datasets['early'],
                ],
                [
                    'label' => __('On Time'),
                    'backgroundColor' => '#06B6D4', // Tailwind cyan-500 (Theme Complementary Cyan)
                    'data' => $datasets['on_time'],
                ],
                [
                    'label' => __('Late'),
                    'backgroundColor' => '#F59E0B', // Tailwind amber-500 (Amber)
                    'data' => $datasets['late'],
                ],
                [
                    'label' => __('Absent / Pending'),
                    'backgroundColor' => '#E11D48', // Tailwind rose-600 (Rose Crimson)
                    'data' => $datasets['pending'],
                ],
            ],
        ];
    }

    /**
     * Get Attendance Status Breakdown Donut Chart Data
     */
    public function getStatusBreakdown(Admin $admin): array
    {
        $statusCounts = AttendanceUser::forAdmin($admin)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'labels' => [__('Early'), __('On Time'), __('Late'), __('Absent')],
            'datasets' => [
                [
                    'backgroundColor' => ['#10B981', '#06B6D4', '#F59E0B', '#E11D48'],
                    'hoverBackgroundColor' => ['#059669', '#0891B2', '#D97706', '#BE123C'],
                    'data' => [
                        (int) ($statusCounts['early'] ?? 0),
                        (int) ($statusCounts['on-time'] ?? 0),
                        (int) ($statusCounts['late'] ?? 0),
                        (int) ($statusCounts['pending'] ?? 0),
                    ],
                ]
            ],
        ];
    }

    /**
     * Get Member Category Breakdown Donut Chart Data
     */
    public function getMemberCategoryBreakdown(Admin $admin): array
    {
        $categoryCounts = User::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        return [
            'labels' => [__('Pre-Teenager'), __('Teenager'), __('Adult')],
            'datasets' => [
                [
                    'backgroundColor' => ['#10B981', '#0D9488', '#6366F1'], // emerald-500, teal-600, indigo-500 (Monochromatic theme shift)
                    'hoverBackgroundColor' => ['#059669', '#0F766E', '#4F46E5'],
                    'data' => [
                        (int) ($categoryCounts['pre-teenager'] ?? 0),
                        (int) ($categoryCounts['teenager'] ?? 0),
                        (int) ($categoryCounts['adult'] ?? 0),
                    ],
                ]
            ],
        ];
    }

    /**
     * Get Upcoming Schedules in scope
     */
    public function getUpcomingSchedules(Admin $admin): Collection
    {
        return Schedule::forAdmin($admin)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->orderBy('clock_in', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($schedule) {
                // Add human readable manageable entity label
                $schedule->scope_name = $schedule->manageable ? $schedule->manageable->name : 'N/A';
                return $schedule;
            });
    }

    /**
     * Get Top 5 Performing Groups ranked by attendance rate
     */
    public function getTopGroups(Admin $admin): Collection
    {
        return Group::select('groups.id', 'groups.name')
            ->leftJoin('users', 'users.group_id', '=', 'groups.id')
            ->leftJoin('attendance_users', 'attendance_users.user_id', '=', 'users.id')
            ->selectRaw('groups.id, groups.name, COUNT(attendance_users.id) as total_records, SUM(CASE WHEN attendance_users.status IN (\'early\', \'on-time\', \'late\') THEN 1 ELSE 0 END) as attended_records')
            ->groupBy('groups.id', 'groups.name')
            ->get()
            ->map(function ($row) {
                $row->rate = $row->total_records > 0 ? round(($row->attended_records / $row->total_records) * 100, 1) : 0;
                return $row;
            })
            ->sortByDesc('rate')
            ->take(5)
            ->values();
    }

    /**
     * Get count of missed schedules (past schedules with no attendance session)
     */
    public function getMissedSchedules(Admin $admin): int
    {
        return Schedule::forAdmin($admin)
            ->where('date', '<', now()->toDateString())
            ->whereDoesntHave('attendances')
            ->count();
    }
}
