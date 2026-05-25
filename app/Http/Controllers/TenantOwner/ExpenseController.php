<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\ExpenseService;
use Illuminate\Http\Request;
use Throwable;

class ExpenseController extends Controller
{
    public function index(Request $request, ExpenseService $expenseService)
    {
        $expenses = $expenseService->paginate(
            search: $request->search,
            category: $request->category
        );

        $stats = $expenseService->getStats();
        $rooms = $expenseService->getRooms();

        return view('tenant_owner.expenses.index', compact(
            'expenses',
            'stats',
            'rooms'
        ));
    }

    public function store(Request $request, string $_, ExpenseService $expenseService)
    {
        $request->validate([
            'room_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'amount' => ['required', 'integer', 'min:1'],
            'expense_date' => ['required', 'date'],
        ]);

        try {
            $expenseService->store($request->only([
                'room_id',
                'category',
                'title',
                'description',
                'amount',
                'expense_date',
            ]));

            return back()->with('success', 'Pengeluaran berhasil ditambahkan');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pengeluaran gagal ditambahkan');
        }
    }
}
