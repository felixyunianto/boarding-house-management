<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\ReportRepository;

class ReportService
{
    public function __construct(
        protected ReportRepository $reportRepository
    ) {}

    public function getSummary(int $month, int $year): array
    {
        return $this->reportRepository->getSummary($month, $year);
    }

    public function getRevenueChart(int $range): array
    {
        return $this->reportRepository->getRevenueChart($range);
    }

    public function getRecentTransactions()
    {
        return $this->reportRepository->getRecentTransactions();
    }

    public function getExpenseChart(int $range): array
    {
        return $this->reportRepository->getExpenseChart($range);
    }

    public function getFinancialReport(): array
    {
        $month = now()->month;
        $year = now()->year;

        return [
            'stats' => $this->reportRepository->getSummary($month, $year),
            'payments' => $this->reportRepository->getLatestPayments(20),
            'expenses' => $this->reportRepository->getLatestExpenses(20),
        ];
    }
}
