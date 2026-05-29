<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Bill;
use App\Models\Tenant\Expense;
use App\Models\Tenant\Payment;

class ReportRepository
{
    public function getSummary(int $month, int $year): array
    {
        $revenue = Payment::query()
            ->where('status', 'paid')
            ->whereMonth('paid_at', $month)
            ->whereYear('paid_at', $year)
            ->sum('amount');

        $expenses = Expense::query()
            ->whereMonth('expense_date', $month)
            ->whereYear('expense_date', $year)
            ->sum('amount');

        $overdue = Bill::query()
            ->where('status', 'overdue')
            ->sum('amount');

        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'profit' => $revenue - $expenses,
            'overdue' => $overdue,
        ];
    }

    public function getRevenueChart(int $range): array
    {
        $start = now()
            ->copy()
            ->subMonths($range - 1)
            ->startOfMonth();

        $end = now()
            ->copy()
            ->endOfMonth();

        $payments = Payment::query()
            ->selectRaw('YEAR(paid_at) as year, MONTH(paid_at) as month, SUM(amount) as total')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end])
            ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->get()
            ->keyBy(fn($item) => $item->year . '-' . $item->month);

        $months = [];

        for ($i = 0; $i < $range; $i++) {
            $date = $start->copy()->addMonths($i);
            $key = $date->year . '-' . $date->month;

            $months[] = [
                'label' => strtoupper($date->translatedFormat('M')),
                'month' => $date->month,
                'year' => $date->year,
                'total' => (int) ($payments[$key]->total ?? 0),
                'active' => $date->isSameMonth(now()),
            ];
        }

        return $months;
    }

    public function getRecentTransactions()
    {
        $payments = Payment::query()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($payment) => [
                'type' => 'income',
                'title' => 'Pembayaran',
                'description' => $payment->payment_method ?? '-',
                'amount' => $payment->amount,
                'date' => $payment->paid_at ?? $payment->created_at,
            ]);

        $expenses = Expense::query()
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($expense) => [
                'type' => 'expense',
                'title' => $expense->title,
                'description' => $expense->category,
                'amount' => $expense->amount,
                'date' => $expense->expense_date,
            ]);

        return $payments
            ->concat($expenses)
            ->sortByDesc('date')
            ->take(10)
            ->values();
    }

    public function getExpenseChart(int $range): array
    {
        $start = now()
            ->copy()
            ->subMonths($range - 1)
            ->startOfMonth();

        $end = now()
            ->copy()
            ->endOfMonth();

        $expenses = Expense::query()
            ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
            ->whereBetween('expense_date', [$start, $end])
            ->groupByRaw('YEAR(expense_date), MONTH(expense_date)')
            ->get()
            ->keyBy(fn($item) => $item->year . '-' . $item->month);

        $months = [];

        for ($i = 0; $i < $range; $i++) {

            $date = $start->copy()->addMonths($i);

            $key = $date->year . '-' . $date->month;

            $months[] = [
                'label' => strtoupper($date->translatedFormat('M')),
                'month' => $date->month,
                'year' => $date->year,
                'total' => (int) ($expenses[$key]->total ?? 0),
                'active' => $date->isSameMonth(now()),
            ];
        }

        return $months;
    }

    public function getLatestPayments(int $limit = 20)
    {
        return Payment::query()
            ->with('bill.room')
            ->where('status', 'paid')
            ->latest('paid_at')
            ->limit($limit)
            ->get();
    }

    public function getLatestExpenses(int $limit = 20)
    {
        return Expense::query()
            ->latest('expense_date')
            ->limit($limit)
            ->get();
    }
}
