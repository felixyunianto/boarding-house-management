<?php

namespace App\Services\Admin;

use App\Repositories\Admin\PaymentRepository;

class PaymentService
{
    public function __construct(
        protected PaymentRepository $paymentRepository
    ) {}

    public function paginate()
    {
        return $this->paymentRepository->paginate();
    }

    public function find(int $id)
    {
        return $this->paymentRepository->find($id);
    }

    public function getStats(): array
    {
        return $this->paymentRepository->getStats();
    }

    public function getTopTenants()
    {
        return $this->paymentRepository->getTopTenants();
    }
}
