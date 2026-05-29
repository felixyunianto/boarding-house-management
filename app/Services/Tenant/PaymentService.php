<?php

namespace App\Services\Tenant;

use App\Repositories\Tenant\PaymentRepository;

class PaymentService
{
    public function __construct(
        protected PaymentRepository $paymentRepository
    ) {}

    public function paginate(int $userId, ?string $status = null, ?string $search = null)
    {
        return $this->paymentRepository->paginate(
            userId: $userId,
            status: $status,
            search: $search
        );
    }

    public function getStats(int $userId): array
    {
        return $this->paymentRepository->getStats($userId);
    }

    public function findForUser(int $id, int $userId)
    {
        return $this->paymentRepository->findForUser($id, $userId);
    }
}
