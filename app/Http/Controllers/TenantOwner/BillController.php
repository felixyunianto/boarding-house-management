<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\BillService;
use Illuminate\Http\Request;
use Throwable;

class BillController extends Controller
{
    public function index(Request $request, BillService $billService)
    {
        $bills = $billService->paginate(
            search: $request->search,
            status: $request->status
        );

        $stats = $billService->getStats();

        $activeResidents = $billService->getActiveResidents();

        return view('tenant_owner.bills.index', compact('bills', 'stats', 'activeResidents'));
    }

    public function store(Request $request, string $tenant, BillService $billService)
    {
        $request->validate([
            'room_user_id' => ['required', 'integer',],
            'period_start' => ['required', 'date',],
            'period_end' => ['required', 'date', 'after_or_equal:period_start',],
            'amount' => ['required', 'integer', 'min:1',],
            'due_date' => ['required', 'date',],
            'description' => ['nullable', 'string', 'max:1000',],
        ]);

        try {

            $billService->store(
                $request->only(['room_user_id', 'period_start', 'period_end', 'amount', 'due_date', 'description',])
            );

            return redirect()->route('tenant-owner.bills.index', ['tenant' => $tenant,])->with('success', 'Tagihan berhasil dibuat');
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tagihan gagal dibuat'
                );
        }
    }

    public function show(string $_, int $id, BillService $billService)
    {
        $bill = $billService->find($id);

        return view('tenant_owner.bills.show', compact('bill'));
    }

    public function markPaid(string $_, int $bill, BillService $billService)
    {
        try {
            $billService->markPaid($bill);

            return back()->with('success', 'Tagihan berhasil ditandai lunas');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Tagihan gagal ditandai lunas');
        }
    }

    public function cancel(string $_, int $id, BillService $billService)
    {
        try {
            $billService->cancel($id);

            return back()->with(
                'success',
                'Tagihan berhasil dibatalkan'
            );
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Tagihan gagal dibatalkan'
            );
        }
    }

    public function update( Request $request, string $_, int $bill, BillService $billService) {
        $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
            'amount' => ['required', 'integer', 'min:1'],
            'due_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $billService->update($bill, $request->only([
                'title',
                'period_start',
                'period_end',
                'amount',
                'due_date',
                'description',
            ]));

            return back()->with('success', 'Tagihan berhasil diperbarui');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Tagihan gagal diperbarui');
        }
    }
}
