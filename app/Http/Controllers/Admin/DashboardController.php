<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;

class DashboardController extends Controller
{
    public function index(DashboardService $dashboardService)
    {
        $stats = $dashboardService->getStats();
        $latestOwners = $dashboardService->getLatestOwners();
        $latestTenants = $dashboardService->getLatestTenants();

        return view('admin.dashboard.index', compact(
            'stats',
            'latestOwners',
            'latestTenants'
        ));
    }
}
