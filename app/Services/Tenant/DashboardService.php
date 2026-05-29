<?php

namespace App\Services\Tenant;

use App\Repositories\Tenant\DashboardRepository;

class DashboardService
{
    public function __construct(
        protected DashboardRepository $dashboardRepository
    ) {}

    public function get(int $userId): array
    {
        return [
            'room' => $this->dashboardRepository->getCurrentRoom($userId),
            'stats' => $this->dashboardRepository->getStats($userId),
            'latestPayment' => $this->dashboardRepository->getLatestPayment($userId),
            'latestBills' => $this->dashboardRepository->getLatestBills($userId),
            'nextBill' => $this->dashboardRepository->getNextUnpaidBill($userId),
        ];
    }
}
