<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Attendance;
use App\Models\AttendanceUser;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceDashboardService
{
    /**
     * Get General Attendance KPI Stats
     */
    public function getKpiStats(Admin $admin): array
    {
        $totalSessions = Attendance::forAdmin($admin)->count();

        // Calculate overall historical attendance rate
        $stats = AttendanceUser::forAdmin($admin)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status IN ('early', 'on-time', 'late') THEN 1 ELSE 0 END) as attended")
            ->first();

        $overallRate = ($stats && $stats->total > 0) ? round(($stats->attended / $stats->total) * 100, 1) : 0;

        // Sessions this month
        $sessionsThisMonth = Attendance::forAdmin($admin)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->count();

        return [
            'total_sessions' => $totalSessions,
            'sessions_this_month' => $sessionsThisMonth,
            'overall_attendance_rate' => $overallRate,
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
                        (int) ($statusCounts['pending'] ?? 0), // Assuming pending/absent
                    ],
                ],
            ],
        ];
    }

    /**
     * Get Monthly Attendance Chart Data (last 6 months)
     */
    public function getMonthlyTrend(Admin $admin): array
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = now()->subMonths($i);
        }

        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();

        $attendances = Attendance::forAdmin($admin)
            ->where('date', '>=', $sixMonthsAgo->toDateString())
            ->get();

        $attendanceIds = $attendances->pluck('id')->toArray();

        $stats = [];
        if (!empty($attendanceIds)) {
            $stats = AttendanceUser::whereIn('attendance_id', $attendanceIds)
                ->join('attendances', 'attendance_users.attendance_id', '=', 'attendances.id')
                ->selectRaw("TO_CHAR(attendances.date, 'YYYY-MM') as month_key, COUNT(*) as total, SUM(CASE WHEN status IN ('early', 'on-time', 'late') THEN 1 ELSE 0 END) as attended")
                ->groupBy('month_key')
                ->get()
                ->keyBy('month_key');
        }

        $labels = [];
        $rates = [];

        foreach ($months as $month) {
            $monthKey = $month->format('Y-m');
            $labels[] = $month->translatedFormat('M Y');
            
            if (isset($stats[$monthKey]) && $stats[$monthKey]->total > 0) {
                $rates[] = round(($stats[$monthKey]->attended / $stats[$monthKey]->total) * 100, 1);
            } else {
                $rates[] = 0;
            }
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => __('Attendance Rate (%)'),
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'data' => $rates,
                    'fill' => true,
                    'tension' => 0.4,
                ]
            ]
        ];
    }

    /**
     * Get Attendance per User Categories per Month
     * Returns attendance stats grouped by user category for a specific month.
     */
    public function getAttendanceByCategory(Admin $admin, ?string $month = null): array
    {
        // Default to current month if not provided
        if (!$month) {
            $month = now()->format('Y-m');
        }

        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        $attendances = Attendance::forAdmin($admin)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $attendanceIds = $attendances->pluck('id')->toArray();

        // Default categories
        $categories = ['pre-teenager', 'teenager', 'adult'];
        
        $results = [];
        foreach ($categories as $cat) {
            $results[$cat] = [
                'total' => 0,
                'attended' => 0,
                'rate' => 0,
            ];
        }

        if (!empty($attendanceIds)) {
            $stats = AttendanceUser::whereIn('attendance_id', $attendanceIds)
                ->join('users', 'attendance_users.user_id', '=', 'users.id')
                ->selectRaw("users.category, COUNT(*) as total, SUM(CASE WHEN status IN ('early', 'on-time', 'late') THEN 1 ELSE 0 END) as attended")
                ->groupBy('users.category')
                ->get();

            foreach ($stats as $stat) {
                $cat = $stat->category ?? 'unknown';
                if (isset($results[$cat])) {
                    $results[$cat]['total'] = (int) $stat->total;
                    $results[$cat]['attended'] = (int) $stat->attended;
                    $results[$cat]['rate'] = $stat->total > 0 ? round(($stat->attended / $stat->total) * 100, 1) : 0;
                }
            }
        }

        $labels = [__('Pre-Teenager'), __('Teenager'), __('Adult')];
        $rates = [
            $results['pre-teenager']['rate'],
            $results['teenager']['rate'],
            $results['adult']['rate'],
        ];

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => __('Attendance Rate (%)'),
                    'backgroundColor' => ['#10B981', '#0D9488', '#6366F1'],
                    'data' => $rates,
                ]
            ],
            'raw_data' => $results,
            'selected_month' => $month,
        ];
    }
}
