<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\DashboardService;

class DashboardController extends Controller
{
    public function index(DashboardService $dashboardService)
    {
        $stats = $dashboardService->getStats();
        $latestResidents = $dashboardService->getLatestResidents();
        $activities = $dashboardService->getActivities();
        $monthlyRevenueChart = $dashboardService->getMonthlyRevenueChart();
        $latestPayments = $dashboardService->getLatestPayments();

        return view('tenant_owner.dashboard.index', compact(
            'stats',
            'latestResidents',
            'activities',
            'monthlyRevenueChart',
            'latestPayments'
        ));
    }
}
