<?php

namespace App\Http\Controllers\Main\Attendance;

use App\Http\Controllers\Controller;
use App\Services\AttendanceDashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ViewAttendanceDashboardController extends Controller
{
    protected AttendanceDashboardService $dashboardService;

    public function __construct(AttendanceDashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Handle the incoming request to display the attendance dashboard.
     */
    public function index(Request $request): Response
    {
        $admin = $request->user();
        
        // Get month filter from query param, default to current month
        $month = $request->query('month');

        return Inertia::render('Attendance/Dashboard', [
            'kpiStats' => $this->dashboardService->getKpiStats($admin),
            'statusBreakdown' => $this->dashboardService->getStatusBreakdown($admin),
            'monthlyTrend' => $this->dashboardService->getMonthlyTrend($admin),
            'attendanceByCategory' => $this->dashboardService->getAttendanceByCategory($admin, $month),
            'filters' => [
                'month' => $month ?? now()->format('Y-m'),
            ],
        ]);
    }
}
