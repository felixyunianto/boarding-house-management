<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\Owner\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(DashboardService $dashboardService)
    {
        $stats = $dashboardService->getStats(Auth::id());
        $tenants = $dashboardService->getTenants(Auth::id());

        return view('owner.dashboard.index', compact(
            'stats',
            'tenants'
        ));
    }
}
