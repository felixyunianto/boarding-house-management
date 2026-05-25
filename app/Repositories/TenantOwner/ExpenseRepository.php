<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant\Expense;
use App\Models\Tenant\Room;

class ExpenseRepository
{
    public function paginate(?string $search = null, ?string $category = null, int $perPage = 10)
    {
        return Expense::query()
            ->with('room')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, fn($query) => $query->where('category', $category))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getStats(): array
    {
        return [
            'total_expenses' => Expense::query()->count(),

            'monthly_expenses' => Expense::query()
                ->whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)
                ->sum('amount'),

            'maintenance_expenses' => Expense::query()
                ->where('category', 'maintenance')
                ->sum('amount'),

            'utility_expenses' => Expense::query()
                ->where('category', 'utility')
                ->sum('amount'),
        ];
    }

    public function getRooms()
    {
        return Room::query()
            ->where('status', '!=', 'inactive')
            ->orderBy('name')
            ->get();
    }

    public function create(array $data): Expense
    {
        return Expense::create($data);
    }
}
