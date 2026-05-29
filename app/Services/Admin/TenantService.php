<?php

namespace App\Services\Admin;

use App\Repositories\Admin\TenantRepository;

class TenantService
{
    public function __construct(
        protected TenantRepository $tenantRepository
    ) {}

    public function paginate()
    {
        return $this->tenantRepository->paginate();
    }

    public function findWithOwner(int $id)
    {
        return $this->tenantRepository->findWithOwner($id);
    }

    public function toggleStatus(int $id): void
    {
        $tenant = $this->tenantRepository->find($id);

        $this->tenantRepository->update($id, [
            'status' => $tenant->status === 'active' ? 'inactive' : 'active',
        ]);
    }
}
