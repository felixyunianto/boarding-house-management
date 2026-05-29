<?php

namespace App\Repositories\Tenant;

use App\Models\Tenant\Bill;

class BillRepository
{
    public function paginate(int $userId, ?string $status = null, ?string $search = null, int $perPage = 10)
    {
        return Bill::query()
            ->with('room')
            ->where('user_id', $userId)
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getStats(int $userId): array
    {
        return [
            'total' => Bill::query()
                ->where('user_id', $userId)
                ->count(),
            'unpaid' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'unpaid')
                ->count(),

            'paid' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'paid')
                ->count(),

            'overdue' => Bill::query()
                ->where('user_id', $userId)
                ->where('status', 'overdue')
                ->count(),
        ];
    }

    public function findForUser(int $id, int $userId): Bill
    {
        return Bill::query()->with(['room', 'payments'])->where('user_id', $userId)
            ->findOrFail($id);
    }
}
