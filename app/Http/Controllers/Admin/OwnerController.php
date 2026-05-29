<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\OwnerService;
use Illuminate\Http\Request;
use Throwable;

class OwnerController extends Controller
{
    public function index(OwnerService $ownerService)
    {
        $owners = $ownerService->paginate();

        return view('admin.owners.index', compact('owners'));
    }

    public function show(int $owner, OwnerService $ownerService)
    {
        $owner = $ownerService->findWithTenants($owner);

        return view('admin.owners.show', compact('owner'));
    }

    public function toggleStatus(int $owner, OwnerService $ownerService)
    {
        try {
            $ownerService->toggleStatus($owner);

            return back()->with('success', 'Status owner berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal memperbarui status owner.');
        }
    }
}
