<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\DashboardRepository;

class DashboardService
{
    public function __construct(
        protected DashboardRepository $dashboardRepository
    ) {}

    public function getStats(): array
    {
        return $this->dashboardRepository->getStats();
    }

    public function getLatestResidents()
    {
        return $this->dashboardRepository->getLatestResidents();
    }

    public function getActivities(): array
    {
        return $this->dashboardRepository->getActivities();
    }

    public function getMonthlyRevenueChart(int $months = 6): array
    {
        return $this->dashboardRepository->getMonthlyRevenueChart($months);
    }

    public function getLatestPayments(int $limit = 5)
    {
        return $this->dashboardRepository->getLatestPayments($limit);
    }
}
