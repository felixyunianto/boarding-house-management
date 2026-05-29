<?php

namespace App\Services\Tenant;

use App\Repositories\Tenant\BillRepository;

class BillService
{
    public function __construct(
        protected BillRepository $billRepository
    ) {}

    public function paginate(int $userId, ?string $status = null, ?string $search = null)
    {
        return $this->billRepository->paginate(
            userId: $userId,
            status: $status,
            search: $search
        );
    }

    public function getStats(int $userId): array
    {
        return $this->billRepository->getStats($userId);
    }

    public function findForUser(int $id, int $userId)
    {
        return $this->billRepository->findForUser($id, $userId);
    }
}
