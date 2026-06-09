<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\RoomService;
use Illuminate\Http\Request;
use Throwable;

class RoomController extends Controller
{
    public function index(Request $request, RoomService $roomService)
    {
        $rooms = $roomService->paginate(
            search: $request->search,
            status: $request->status
        );

        $stats = $roomService->getStats();

        return view('tenant_owner.rooms.index', compact('rooms', 'stats'));
    }

    public function store(Request $request, RoomService $roomService)
    {
        $request->validateWithBag('createRoom', [
            'name' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $roomService->create($request->only([
                'name',
                'price',
                'status',
                'description',
            ]));

            return back()->with('success', 'Kamar berhasil dibuat');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Kamar gagal dibuat');
        }
    }

    public function show(string $_, int $room, RoomService $roomService)
    {
        $room = $roomService->findWithHistory($room);

        return view('tenant_owner.rooms.show', compact('room'));
    }

    public function update(Request $request, string $_, int $room, RoomService $roomService)
    {
        $request->validateWithBag('updateRoom', [
            'name' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $roomService->update($room, $request->only([
                'name',
                'price',
                'status',
                'description',
            ]));

            return back()->with('success', 'Kamar berhasil diperbarui');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Kamar gagal diperbarui');
        }
    }

    public function destroy(string $tenant, int $room, RoomService $roomService)
    {
        try {
            $roomService->inactive($room);

            return redirect()
                ->route('tenant-owner.rooms.index', [
                    'tenant' => $tenant,
                ])
                ->with('success', 'Kamar berhasil dinonaktifkan');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Kamar gagal dinonaktifkan');
        }
    }

    public function activate(string $tenant, int $room, RoomService $roomService)
    {
        try {
            $roomService->activate($room);

            return redirect()
                ->route('tenant-owner.rooms.index', [
                    'tenant' => $tenant,
                ])
                ->with('success', 'Kamar berhasil diaktifkan');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Kamar gagal diaktifkan');
        }
    }
}
