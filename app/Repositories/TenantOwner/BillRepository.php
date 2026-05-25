<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Bill;
use App\Models\Tenant\Payment;
use App\Models\Tenant\RoomUser;
use App\Models\User;

class BillRepository
{
    public function paginate(?string $search = null, ?string $status = null, int $perPage = 10)
    {
        $bills = Bill::query()
            ->with('room')
            ->when(
                $status,
                fn($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $collection = $bills->getCollection();

        $userIds = $collection
            ->pluck('user_id')
            ->unique()
            ->toArray();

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
            ->filter(fn($bill) => $users->has($bill->user_id))
            ->map(function ($bill) use ($users) {

                $bill->resident_user = $users->get(
                    $bill->user_id
                );

                return $bill;
            })
            ->values();

        $bills->setCollection($filtered);

        return $bills;
    }

    public function getStats(): array
    {
        return [

            'total_bills' => Bill::query()
                ->count(),

            'unpaid_bills' => Bill::query()
                ->where('status', 'unpaid')
                ->count(),

            'paid_bills' => Bill::query()
                ->where('status', 'paid')
                ->count(),

            'total_unpaid_amount' => Bill::query()
                ->whereIn('status', [
                    'unpaid',
                    'overdue'
                ])
                ->sum('amount'),

        ];
    }

    public function getActiveResidents()
    {
        $residents = RoomUser::query()
            ->with('room')
            ->where('status', 'active')
            ->latest()
            ->get();

        $userIds = $residents
            ->pluck('user_id')
            ->unique()
            ->toArray();

        $users = User::query()
            ->whereIn('id', $userIds)
            ->where('status', 'active')
            ->get()
            ->keyBy('id');

        return $residents
            ->filter(fn($resident) => $users->has($resident->user_id))
            ->map(function ($resident) use ($users) {

                $resident->user = $users->get(
                    $resident->user_id
                );

                return $resident;
            })
            ->values();
    }

    public function findRoomUser(int $id): RoomUser
    {
        return RoomUser::query()
            ->with('room')
            ->findOrFail($id);
    }

    public function create(array $data): Bill
    {
        return Bill::create($data);
    }

    public function find(int $id): Bill
    {
        $bill = Bill::query()->with('room')->findOrFail($id);

        $bill->resident_user = User::findOrFail($bill->user_id);

        return $bill;
    }

    public function update(int $id, array $data): void
    {
        Bill::findOrFail($id)->update($data);
    }

    public function createPayment(array $data): Payment
    {
        return Payment::create($data);
    }
}
