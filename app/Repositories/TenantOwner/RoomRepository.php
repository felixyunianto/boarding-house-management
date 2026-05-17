<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Room;
use App\Models\User;

class RoomRepository
{
    public function paginate(?string $search = null, ?string $status = null, int $perPage = 10)
    {
        $rooms = Room::query()
            ->with(['activeResident'])
            ->when($search, fn($query) => $query->where('name', 'like', "%{$search}%"))
            ->when(
                $status,
                fn($query) => $query->where('status', $status),
                fn($query) => $query->where('status', '!=', 'inactive')
            )
            ->latest()
            ->simplePaginate($perPage)
            ->withQueryString();

        $roomUsers = collect($rooms->items())
            ->pluck('activeResident')
            ->filter();

        $userIds = $roomUsers->pluck('user_id')->toArray();

        $users = User::whereIn('id', $userIds)
            ->get()
            ->keyBy('id');

        collect($rooms->items())->each(function ($room) use ($users) {
            if ($room->activeResident) {
                $room->resident_user = $users->get($room->activeResident->user_id);
            }
        });

        return $rooms;
    }

    public function getStats(): array
    {
        return [
            'total' => Room::query()
                ->where('status', '!=', 'inactive')
                ->count(),

            'occupied' => Room::query()
                ->where('status', 'occupied')
                ->count(),

            'available' => Room::query()
                ->where('status', 'available')
                ->count(),

            'maintenance' => Room::query()
                ->where('status', 'maintenance')
                ->count(),
        ];
    }

    public function create(array $data)
    {
        return Room::create($data);
    }

    public function find(int $id): Room
    {
        return Room::findOrFail($id);
    }

    public function update(int $id, array $data): Room
    {
        $room = Room::findOrFail($id);

        $room->update($data);

        return $room;
    }

    public function inactive(int $id): void
    {
        $room = Room::findOrFail($id);

        $room->update([
            'status' => 'inactive',
        ]);
    }
}
