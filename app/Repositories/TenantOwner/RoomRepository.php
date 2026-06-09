<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Room;
use App\Models\Tenant\RoomUser;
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

    public function activate(int $id): void
    {
        $room = Room::findOrFail($id);

        $room->update([
            'status' => 'available',
        ]);
    }

    public function findWithHistory(int $id)
    {
        $room = Room::findOrFail($id);

        $histories = RoomUser::query()
            ->where('room_id', $room->id)
            ->latest('check_in')
            ->get();

        $users = User::query()
            ->whereIn('id', $histories->pluck('user_id')->unique())
            ->get()
            ->keyBy('id');

        $histories->transform(function ($history) use ($users) {
            $history->user = $users->get($history->user_id);

            return $history;
        });

        $room->histories = $histories;

        return $room;
    }
}
