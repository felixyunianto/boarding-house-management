<?php

namespace App\Repositories\Tenant;

use App\Models\Tenant\Bill;
use App\Models\Tenant\Payment;
use App\Models\Tenant\RoomUser;

class DashboardRepository
{
    public function getCurrentRoom(int $userId)
    {
        return RoomUser::query()->with('room')->where('user_id', $userId)->where('status', 'active')->latest()->first();
    }

    public function getStats(int $userId): array
    {
        return [
            'unpaid_bills' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'unpaid')
                ->count(),

            'overdue_bills' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'overdue')
                ->count(),

            'paid_bills' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'paid')
                ->count(),

            'total_payments' => Payment::query()
                ->where('status', 'paid')
                ->whereHas('bill', fn($q) => $q->where('user_id', $userId))
                ->sum('amount'),
        ];
    }

    public function getLatestPayment(int $userId)
    {
        return Payment::query()->with('bill')->whereHas('bill', fn($q) => $q->where('user_id', $userId))->latest()->first();
    }

    public function getLatestBills(int $userId, int $limit = 5)
    {
        return Bill::query()->with('room')->where('user_id', $userId)->latest()->limit($limit)->get();
    }

    public function getNextUnpaidBill(int $userId)
    {
        return Bill::query()->where('user_id', $userId)->whereIn('status', ['unpaid', 'overdue'])->orderBy('due_date')->first();
    }
}
