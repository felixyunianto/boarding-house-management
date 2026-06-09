<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\RoomRepository;
use Illuminate\Validation\ValidationException;

class RoomService
{
    public function __construct(
        protected RoomRepository $roomRepository
    ) {}

    public function paginate(?string $search = null, ?string $status = null)
    {
        return $this->roomRepository->paginate(
            search: $search,
            status: $status
        );
    }

    public function getStats(): array
    {
        return $this->roomRepository->getStats();
    }

    public function create(array $data)
    {
        return $this->roomRepository->create([
            'name' => $data['name'],
            'price' => $data['price'],
            'status' => $data['status'] ?? 'available',
            'description' => $data['description'] ?? null,
        ]);
    }

    public function find(int $id)
    {
        return $this->roomRepository->find($id);
    }

    public function update(int $id, array $data)
    {
        return $this->roomRepository->update($id, [
            'name' => $data['name'],
            'price' => $data['price'],
            'status' => $data['status'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function inactive(int $id): void
    {
        $room = $this->roomRepository->find($id);

        if ($room->status === 'occupied') {

            throw ValidationException::withMessages([
                'room' => 'Kamar masih ditempati penghuni.',
            ]);
        }

        $this->roomRepository->inactive($id);
    }

    public function activate(int $id): void
    {
        $room = $this->roomRepository->find($id);

        $this->roomRepository->activate($id);
    }

    public function findWithHistory(int $id)
    {
        return $this->roomRepository->findWithHistory($id);
    }
}
