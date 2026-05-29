<?php

namespace App\Services\Admin;

use App\Repositories\Admin\OwnerRepository;

class OwnerService
{
    public function __construct(
        protected OwnerRepository $ownerRepository
    ) {}

    public function paginate()
    {
        return $this->ownerRepository->paginate();
    }

    public function findWithTenants(int $id)
    {
        return $this->ownerRepository->findWithTenants($id);
    }

    public function toggleStatus(int $id): void
    {
        $owner = $this->ownerRepository->find($id);

        $this->ownerRepository->update($id, [
            'status' => $owner->status === 'active' ? 'inactive' : 'active',
        ]);
    }
}
