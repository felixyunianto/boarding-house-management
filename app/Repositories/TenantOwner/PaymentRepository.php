<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Payment;
use App\Models\User;

class PaymentRepository
{
    public function paginate(?string $search = null, ?string $status = null, int $perPage = 10)
    {
        $payments = Payment::query()
            ->with(['bill.room'])
            ->when($status, fn($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $collection = $payments->getCollection();

        $userIds = $collection->pluck('bill.user_id')->filter()->unique()->toArray();

        $users = User::query()
            ->whereIn('id', $userIds)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->get()
            ->keyBy('id');

        $filtered = $collection
            ->filter(function ($payment) use ($users) {
                return $payment->bill && $users->has($payment->bill->user_id);
            })
            ->map(function ($payment) use ($users) {
                $payment->resident_user = $users->get($payment->bill->user_id);

                return $payment;
            })
            ->values();

        $payments->setCollection($filtered);

        return $payments;
    }

    public function getStats(): array
    {
        return [
            'total_payments' => Payment::query()->count(),

            'paid_payments' => Payment::query()
                ->where('status', 'paid')
                ->count(),

            'pending_payments' => Payment::query()
                ->where('status', 'pending')
                ->count(),

            'total_paid_amount' => Payment::query()
                ->where('status', 'paid')
                ->sum('amount'),
        ];
    }

    public function find(int $id): Payment
    {
        $payment = Payment::query()
            ->with(['bill.room'])
            ->findOrFail($id);

        $payment->resident_user = User::findOrFail(
            $payment->bill->user_id
        );

        return $payment;
    }
}
