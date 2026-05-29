<?php

namespace App\Services\Admin;

use App\Repositories\Admin\DashboardRepository;

class DashboardService
{
    public function __construct(
        protected DashboardRepository $dashboardRepository
    ) {}

    public function getStats(): array
    {
        return $this->dashboardRepository->getStats();
    }

    public function getLatestOwners()
    {
        return $this->dashboardRepository->getLatestOwners();
    }

    public function getLatestTenants()
    {
        return $this->dashboardRepository->getLatestTenants();
    }
}
