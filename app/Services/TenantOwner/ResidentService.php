<?php

namespace App\Services\TenantOwner;

use App\Mail\ResidentInvitationMail;
use App\Models\Tenant;
use App\Models\Tenant\RoomUser;
use App\Repositories\TenantOwner\ResidentRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class ResidentService
{
    public function __construct(
        protected ResidentRepository $residentRepository
    ) {}

    public function paginate(?string $search = null, ?string $status = null)
    {
        return $this->residentRepository->paginate(search: $search, status: $status);
    }

    public function getStats(): array
    {
        return $this->residentRepository->getStats();
    }

    public function getAvailableRooms()
    {
        return $this->residentRepository->getAvailableRooms();
    }

    public function create(array $data, Tenant $tenant)
    {
        return DB::transaction(function () use ($data, $tenant) {
            $room = $this->residentRepository->findRoom($data['room_id']);

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar sudah tidak tersedia.',
                ]);
            }

            $user = $this->residentRepository->createUser([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => null,
                'role' => 'tenant',
                'status' => 'pending',
                'email_verified_at' => null,
            ]);

            $this->residentRepository->attachUserToTenant(
                userId: $user->id,
                tenantId: $tenant->id,
                role: 'tenant'
            );

            $invitation = $this->residentRepository->createInvitation([
                'user_id' => $user->id,
                'token' => Str::random(64),
                'expires_at' => now()->addDays(3),
            ]);

            $url = route('invitation.verify', [
                'token' => $invitation->token
            ]);

            if (app()->environment('local')) {
                session()->flash('invitation_url', $url);
            } else {
                Mail::to($user->email)
                    ->send(new ResidentInvitationMail($user, $url));
            }

            $this->residentRepository->inactiveActiveRoomUsers($user->id);

            $this->residentRepository->createRoomUser([
                'room_id' => $room->id,
                'user_id' => $user->id,
                'check_in' => $data['check_in'],
                'status' => 'active',
            ]);

            $this->residentRepository->updateRoomStatus($room, 'occupied');

            return $user;
        });
    }

    public function find(int $id): RoomUser
    {
        return $this->residentRepository->findAssignment($id);
    }

    public function update(int $id, array $data): void
    {
        $resident = $this->residentRepository->findAssignment($id);

        $this->residentRepository->updateUser($resident->user_id, [
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if ((int) $resident->room_id !== (int) $data['room_id']) {
            $newRoom = $this->residentRepository->findRoom($data['room_id']);

            if ($newRoom->status !== 'available') {
                throw ValidationException::withMessages([
                    'room_id' => 'Kamar yang dipilih tidak tersedia.',
                ]);
            }

            $oldRoom = $this->residentRepository->findRoom($resident->room_id);

            $this->residentRepository->updateRoomStatus($oldRoom, 'available');
            $this->residentRepository->updateRoomStatus($newRoom, 'occupied');
        }

        $this->residentRepository->updateRoomUser($resident->id, [
            'room_id' => $data['room_id'],
            'check_in' => $data['check_in'],
        ]);
    }

    public function inactive(int $id, array $data): void
    {
        $resident = $this->residentRepository->findAssignment($id);

        $this->residentRepository->updateRoomUser($resident->id, [
            'status' => 'inactive',
            'check_out' => $data['check_out'],
            'checkout_note' => $data['checkout_note'] ?? null,
        ]);

        $this->residentRepository->updateUser($resident->user_id, [
            'status' => 'inactive',
        ]);

        $this->residentRepository->expirePendingInvitations($resident->user_id);

        $room = $this->residentRepository->findRoom($resident->room_id);

        $this->residentRepository->updateRoomStatus($room, 'available');
    }

    public function reactivate(int $userId, array $data): void
    {
        $user = $this->residentRepository->findUser($userId);

        $room = $this->residentRepository->findRoom($data['room_id']);

        if ($room->status !== 'available') {
            throw ValidationException::withMessages([
                'room_id' => 'Kamar tidak tersedia.',
            ]);
        }

        $newStatus = (is_null($user->email_verified_at) || is_null($user->password)) ? 'pending' : 'active';

        $this->residentRepository->inactiveActiveRoomUsers($user->id);

        $this->residentRepository->createRoomUser([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'check_in' => $data['check_in'],
            'status' => 'active',
        ]);

        $this->residentRepository->updateUser($user->id, [
            'status' => $newStatus,
        ]);

        $this->residentRepository->updateRoomStatus($room, 'occupied');

        if ($newStatus === 'pending') {
            $this->residentRepository->expirePendingInvitations($user->id);
            $invitation = $this->residentRepository->createInvitation([
                'user_id' => $user->id,
                'token' => Str::random(64),
                'expires_at' => now()->addDays(3),
            ]);
            $url = route('invitation.verify', [
                'token' => $invitation->token,
            ]);
            if (app()->environment('local')) {
                session()->flash('invitation_url', $url);
            } else {
                Mail::to($user->email)->send(
                    new ResidentInvitationMail($user, $url)
                );
            }
        }
    }
}
