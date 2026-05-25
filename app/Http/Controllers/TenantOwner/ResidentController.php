<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\ResidentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ResidentController extends Controller
{
    public function index(Request $request, ResidentService $residentService)
    {
        $residents = $residentService->paginate(
            search: $request->search,
            status: $request->status
        );

        $stats = $residentService->getStats();

        $availableRooms = $residentService->getAvailableRooms();

        return view('tenant_owner.residents.index', compact(
            'residents',
            'availableRooms',
            'stats'
        ));
    }

    public function store(
        Request $request,
        ResidentService $residentService
    ) {

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'room_id' => ['required', 'integer'],
            'check_in' => ['required', 'date'],
        ]);

        try {
            $residentService->create(
                $request->only([
                    'name',
                    'email',
                    'room_id',
                    'check_in',
                ]),
                tenant: app('tenant')
            );

            return back()->with('success', 'Penghuni berhasil ditambahkan');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Penghuni gagal ditambahkan');
        }
    }

    public function show(
        string $_,
        int $resident,
        ResidentService $residentService
    ) {
        $resident = $residentService->find($resident);

        $availableRooms = $residentService->getAvailableRooms();

        return view('tenant_owner.residents.show', compact(
            'resident',
            'availableRooms'
        ));
    }

    public function update(
        Request $request,
        string $_,
        int $resident,
        ResidentService $residentService
    ) {
        $roomUser = $residentService->find($resident);

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($roomUser->user_id),
            ],
            'room_id' => ['required', 'integer'],
            'check_in' => ['required', 'date'],
        ]);

        try {
            $residentService->update(
                id: $resident,
                data: $request->only([
                    'name',
                    'email',
                    'room_id',
                    'check_in',
                ])
            );

            return back()->with('success', 'Penghuni berhasil diperbarui');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Penghuni gagal diperbarui');
        }
    }

    public function destroy(
        Request $request,
        string $tenant,
        int $resident,
        ResidentService $residentService
    ) {
        $request->validate([
            'check_out' => ['required', 'date'],
            'checkout_note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $residentService->inactive(
                id: $resident,
                data: $request->only([
                    'check_out',
                    'checkout_note',
                ])
            );

            return redirect()
                ->route('tenant-owner.residents.index', [
                    'tenant' => $tenant,
                ])
                ->with('success', 'Penghuni berhasil checkout');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Checkout penghuni gagal');
        }
    }

    public function reactivate(Request $request, string $tenant, int $resident, ResidentService $residentService)
    {
        $request->validate([
            'room_id' => ['required', 'integer'],
            'check_in' => ['required', 'date'],
        ]);

        $residentService->reactivate(
            userId: $resident,
            data: $request->only(['room_id', 'check_in'])
        );

        return back()->with('success', 'Penghuni berhasil diaktifkan kembali.');
    }
}
