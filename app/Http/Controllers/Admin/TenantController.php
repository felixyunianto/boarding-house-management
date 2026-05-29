<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\TenantService;
use Illuminate\Http\Request;
use Throwable;

class TenantController extends Controller
{
    public function index(TenantService $tenantService)
    {
        $tenants = $tenantService->paginate();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function show(int $tenant, TenantService $tenantService)
    {
        $tenant = $tenantService->findWithOwner($tenant);

        return view('admin.tenants.show', compact('tenant'));
    }

    public function toggleStatus(int $tenant, TenantService $tenantService)
    {
        try {
            $tenantService->toggleStatus($tenant);

            return back()->with('success', 'Status kos berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal memperbarui status kos.');
        }
    }
}
