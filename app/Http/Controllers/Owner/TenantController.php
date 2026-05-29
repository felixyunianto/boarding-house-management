<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class TenantController extends Controller
{
    public function index(Request $request, TenantService $tenantService)
    {
        $tenants = $tenantService->paginateByOwner(Auth::id());

        return view('owner.tenants.index', compact('tenants'));
    }
    public function store(
        Request $request,
        TenantService $tenantService
    ) {
        $request->validate([
            'tenant_name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $tenantService->create(Auth::user(), [
                'name' => $request->tenant_name,
                'address' => $request->address,
            ]);

            return back()->with('success', 'Tenant berhasil dibuat');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Tenant gagal dibuat');
        }
    }
}
