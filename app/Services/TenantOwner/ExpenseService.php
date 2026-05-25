<?php

namespace App\Services\TenantOwner;

use App\Repositories\TenantOwner\ExpenseRepository;
use Illuminate\Support\Facades\Auth;

class ExpenseService
{
    public function __construct(
        protected ExpenseRepository $expenseRepository
    ) {}

    public function paginate(?string $search = null, ?string $category = null)
    {
        return $this->expenseRepository->paginate(
            search: $search,
            category: $category
        );
    }

    public function getStats(): array
    {
        return $this->expenseRepository->getStats();
    }

    public function getRooms()
    {
        return $this->expenseRepository->getRooms();
    }

    public function store(array $data): void
    {
        $this->expenseRepository->create([
            'room_id' => $data['room_id'] ?: null,
            'category' => $data['category'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'created_by' => Auth::id(),
        ]);
    }
}
