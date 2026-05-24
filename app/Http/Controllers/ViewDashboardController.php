<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ViewDashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Handle the incoming request to display the dashboard.
     */
    public function __invoke(Request $request): Response
    {
        $admin = $request->user();

        return Inertia::render('Dashboard', [
            'kpiStats' => $this->dashboardService->getKpiStats($admin),
            'monthlyAttendance' => $this->dashboardService->getMonthlyAttendanceChart($admin),
            'statusBreakdown' => $this->dashboardService->getStatusBreakdown($admin),
            'memberCategoryBreakdown' => $this->dashboardService->getMemberCategoryBreakdown($admin),
            'upcomingSchedules' => $this->dashboardService->getUpcomingSchedules($admin),
            'topGroups' => $this->dashboardService->getTopGroups($admin),
            'missedSchedules' => $this->dashboardService->getMissedSchedules($admin),
        ]);
    }
}
