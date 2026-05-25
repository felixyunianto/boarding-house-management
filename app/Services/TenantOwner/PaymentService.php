<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\PaymentRepository;

class PaymentService
{
    public function __construct(
        protected PaymentRepository $paymentRepository
    ) {}

    public function paginate(?string $search = null, ?string $status = null)
    {
        return $this->paymentRepository->paginate(
            search: $search,
            status: $status
        );
    }

    public function getStats(): array
    {
        return $this->paymentRepository->getStats();
    }

    public function find(int $id)
    {
        return $this->paymentRepository->find($id);
    }
}
