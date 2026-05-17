<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Room;
use App\Models\Tenant\RoomUser;
use App\Models\Tenant\UserInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ResidentRepository
{
    public function paginate(?string $search = null, ?string $status = null, int $perPage = 10)
    {
        $assignments = RoomUser::query()
            ->with('room')
            ->where('status', 'active')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $collection = collect($assignments->items());

        $userIds = $collection->pluck('user_id')->unique()->toArray();

        $users = User::query()
            ->whereIn('id', $userIds)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->get()
            ->keyBy('id');

        $filtered = $collection
            ->filter(fn($assignment) => $users->has($assignment->user_id))
            ->map(function ($assignment) use ($users) {
                $assignment->user = $users->get($assignment->user_id);

                return $assignment;
            })
            ->values();

        $assignments->setCollection($filtered);

        return $assignments;
    }

    public function getStats(): array
    {
        $activeAssignments = RoomUser::query()
            ->where('status', 'active')
            ->get();

        $userIds = $activeAssignments
            ->pluck('user_id')
            ->unique()
            ->toArray();

        return [

            'total' => count($userIds),

            'active' => User::query()
                ->whereIn('id', $userIds)
                ->where('status', 'active')
                ->count(),

            'occupied_rooms' => Room::query()
                ->where('status', 'occupied')
                ->count(),

            'available_rooms' => Room::query()
                ->where('status', 'available')
                ->count(),

        ];
    }

    public function getAvailableRooms()
    {
        return Room::query()
            ->where('status', 'available')
            ->orderBy('name')
            ->get();
    }

    public function createUser(array $data): User
    {
        return User::create($data);
    }

    public function createRoomUser(array $data): RoomUser
    {
        return RoomUser::create($data);
    }

    public function findRoom(int $roomId): Room
    {
        return Room::findOrFail($roomId);
    }

    public function updateRoomStatus(Room $room, string $status): void
    {
        $room->update([
            'status' => $status,
        ]);
    }

    public function createInvitation(array $data): UserInvitation
    {
        return UserInvitation::create($data);
    }

    public function attachUserToTenant(int $userId, int $tenantId, string $role): void
    {
        DB::table('tenant_user')->insert([
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'role' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function findAssignment(int $id): RoomUser
    {
        $resident = RoomUser::query()
            ->with('room')
            ->findOrFail($id);

        $resident->user = User::findOrFail($resident->user_id);

        return $resident;
    }

    public function updateUser(int $id, array $data): void
    {
        User::findOrFail($id)->update($data);
    }

    public function updateRoomUser(int $id, array $data): void
    {
        RoomUser::findOrFail($id)->update($data);
    }

    public function expirePendingInvitations(int $userId): void
    {
        UserInvitation::query()
            ->where('user_id', $userId)
            ->whereNull('used_at')
            ->update([
                'used_at' => now(),
            ]);
    }

    public function findUser(int $id): User
    {
        return User::findOrFail($id);
    }

    public function inactiveActiveRoomUsers(int $userId): void
    {
        RoomUser::query()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->update([
                'status' => 'inactive',
                'check_out' => now()->toDateString(),
            ]);
    }
}
