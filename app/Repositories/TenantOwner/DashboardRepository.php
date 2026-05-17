<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Room;
use App\Models\Tenant\RoomUser;
use App\Models\User;

class DashboardRepository
{
    public function getStats(): array
    {
        $totalRooms = Room::where('status', '!=', 'inactive')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $availableRooms = Room::where('status', 'available')->count();

        $activeResidentIds = RoomUser::where('status', 'active')
            ->pluck('user_id')
            ->unique()
            ->toArray();

        $activeResidents = User::whereIn('id', $activeResidentIds)
            ->where('status', 'active')
            ->count();

        return [
            'total_rooms' => $totalRooms,
            'occupied_rooms' => $occupiedRooms,
            'available_rooms' => $availableRooms,
            'active_residents' => $activeResidents,
            'occupancy_rate' => $totalRooms > 0
                ? round(($occupiedRooms / $totalRooms) * 100)
                : 0,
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
}
