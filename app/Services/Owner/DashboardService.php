<?php

namespace App\Services\Owner;

use App\Repositories\Owner\DashboardRepository;

class DashboardService
{
    public function __construct(
        protected DashboardRepository $dashboardRepository
    ) {}

    public function getStats(int $ownerId): array
    {
        return $this->dashboardRepository->getStats($ownerId);
    }

    public function getTenants(int $ownerId)
    {
        return $this->dashboardRepository->getTenants($ownerId);
    }
}
