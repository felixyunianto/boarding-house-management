<?php

namespace App\Repositories\Owner;

use App\Models\Tenant;
use App\Models\Tenant\Room;
use App\Models\Tenant\RoomUser;
use Illuminate\Support\Facades\DB;

class DashboardRepository
{
    public function getStats(int $ownerId): array
    {
        return [
            'total_tenants' => Tenant::query()
                ->where('owner_id', $ownerId)
                ->count(),

            'active_tenants' => Tenant::query()
                ->where('owner_id', $ownerId)
                ->where('status', 'active')
                ->count(),

            'inactive_tenants' => Tenant::query()
                ->where('owner_id', $ownerId)
                ->where('status', 'inactive')
                ->count(),
        ];
    }

    public function getTenants(int $ownerId)
    {
        return Tenant::query()
            ->where('owner_id', $ownerId)
            ->latest()
            ->get()
            ->map(function ($tenant) {

                config([
                    'database.connections.tenant.database' => $tenant->database_name,
                ]);

                DB::purge('tenant');
                DB::reconnect('tenant');

                $rooms = Room::query()
                    ->where('status', '!=', 'inactive')
                    ->count();

                $residents = RoomUser::query()
                    ->where('status', 'active')
                    ->distinct('user_id')
                    ->count('user_id');

                $occupied = RoomUser::query()
                    ->where('status', 'active')
                    ->distinct('room_id')
                    ->count('room_id');

                $tenant->rooms_count = $rooms;
                $tenant->residents_count = $residents;
                $tenant->occupancy_rate = $rooms > 0
                    ? round(($occupied / $rooms) * 100)
                    : 0;

                return $tenant;
            });
    }
}
