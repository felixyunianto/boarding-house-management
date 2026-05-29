<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Bill;
use App\Models\Tenant\Payment;
use App\Models\Tenant\Room;
use App\Models\Tenant\RoomUser;
use App\Models\User;

class DashboardRepository
{
    public function getStats(): array
    {
        $totalRooms = Room::query()->where('status', '!=', 'inactive')->count();
        $occupiedRooms = Room::query()->where('status', 'occupied')->count();
        $availableRooms = Room::query()->where('status', 'available')->count();
        $activeResidentIds = RoomUser::query()->where('status', 'active')->pluck('user_id')->unique()->toArray();
        $activeResidents = User::query()->whereIn('id', $activeResidentIds)->where('status', 'active')->count();


        $monthlyRevenue = Payment::query()->where('status', 'paid')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount');
        $unpaidAmount = Bill::query()->where('status', 'unpaid')->sum('amount');
        $overdueAmount = Bill::query()->where('status', 'overdue')->sum('amount');
        $paidBills = Bill::query()->where('status', 'paid')->count();

        $pendingResidents = User::query()->whereIn('id', $activeResidentIds)->where('status', 'pending')->count();

        return [
            'total_rooms' => $totalRooms,
            'occupied_rooms' => $occupiedRooms,
            'available_rooms' => $availableRooms,
            'active_residents' => $activeResidents,
            'occupancy_rate' => $totalRooms > 0
                ? round(($occupiedRooms / $totalRooms) * 100)
                : 0,
            'monthly_revenue' => $monthlyRevenue,
            'unpaid_amount' => $unpaidAmount,
            'overdue_amount' => $overdueAmount,
            'paid_bills' => $paidBills,
            'pending_residents' => $pendingResidents
        ];
    }

    public function getLatestResidents(int $limit = 5)
    {
        $residents = RoomUser::query()
            ->with('room')
            ->where('status', 'active')
            ->latest()
            ->limit($limit)
            ->get();

        $userIds = $residents->pluck('user_id')->unique()->toArray();

        $users = User::whereIn('id', $userIds)
            ->get()
            ->keyBy('id');

        return $residents->map(function ($resident) use ($users) {
            $resident->user = $users->get($resident->user_id);

            return $resident;
        });
    }

    public function getActivities(): array
    {
        $activities = [];

        /**
         * PAYMENT ACTIVITIES
         */
        $payments = Payment::query()->with('bill')->latest()->take(5)->get();

        foreach ($payments as $payment) {
            $activities[] = [
                'icon' => 'mdi-cash-check',
                'title' => 'Pembayaran diterima',
                'description' => sprintf(
                    '%s - Rp %s',
                    $payment->bill->invoice_number ?? '-',
                    number_format($payment->amount, 0, ',', '.')
                ),
                'time' => $payment->created_at->diffForHumans(),
            ];
        }

        /**
         * BILL ACTIVITIES
         */
        $bills = Bill::query()->latest()->take(5)->get();

        foreach ($bills as $bill) {
            $activities[] = [
                'icon' => 'mdi-receipt-text-outline',
                'title' => 'Tagihan dibuat',
                'description' => sprintf(
                    '%s - Rp %s',
                    $bill->invoice_number,
                    number_format($bill->amount, 0, ',', '.')
                ),
                'time' => $bill->created_at->diffForHumans(),
            ];
        }

        return collect($activities)->sortByDesc('time')->take(10)->values()->toArray();
    }

    public function getMonthlyRevenueChart(int $months = 6): array
    {
        $start = now()->copy()->subMonth($months - 1)->startOfMonth();
        $end = now()->copy()->endOfMonth();

        $payments  = Payment::query()->selectRaw('YEAR(paid_at) as year, MONTH(paid_at) as month, SUM(amount) as total')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end])
            ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
            ->get()
            ->keyBy(fn($item) => $item->year . '-' . $item->month);

        $data = [];

        for ($i = 0; $i < $months; $i++) {
            $date = $start->copy()->addMonths($i);
            $key = $date->year . '-' . $date->month;

            $data[] = [
                'label' => strtoupper($date->translatedFormat('M')),
                'total' => (int) ($payments[$key]->total ?? 0),
                'active' => $date->isSameMonth(now()),
            ];
        }

        return $data;
    }

    public function getLatestPayments(int $limit = 5)
    {
        return Payment::query()->with('bill.room')->where('status', 'paid')->latest('paid_at')->limit($limit)->get();
    }
}
