<?php

namespace App\Repositories\Tenant;

use App\Models\Tenant\Payment;

class PaymentRepository
{
    public function paginate(int $userId, ?string $status = null, ?string $search = null, int $perPage = 10)
    {
        return Payment::query()
            ->with(['bill', 'bill.room'])
            ->whereHas('bill', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when(
                $status,
                fn($query) =>
                $query->where('status', $status)
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('external_id', 'like', "%{$search}%")
                        ->orWhere('payment_method', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getStats(int $userId): array
    {
        return [
            'total' => Payment::query()->whereHas('bill', fn($q) => $q->where('user_id', $userId))->count(),
            'paid' => Payment::query()->where('status', 'paid')->whereHas('bill', fn($q) => $q->where('user_id', $userId))->count(),
            'pending' => Payment::query()->where('status', 'pending')->whereHas('bill', fn($q) => $q->where('user_id', $userId))->count(),
            'failed' => Payment::query()->where('status', 'failed')->whereHas('bill', fn($q) => $q->where('user_id', $userId))->count(),
        ];
    }

    public function findForUser(int $id, int $userId): Payment
    {
        return Payment::query()->with(['bill', 'bill.room'])->whereHas('bill', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->findOrFail($id);
    }
}
