<?php

namespace App\Http\Controllers\TenantOwner;

use App\Http\Controllers\Controller;
use App\Services\TenantOwner\SettingService;
use Illuminate\Http\Request;
use Throwable;

class SettingController extends Controller
{
    public function index(string $tenant, SettingService $settingService)
    {
        $tenantData = $settingService->getCurrentTenant($tenant);

        return view('tenant_owner.settings.index', compact('tenantData'));
    }

    public function update(
        Request $request,
        string $tenant,
        SettingService $settingService
    ) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            // 'billing_generate_day' => [
            //     'required',
            //     'integer',
            //     'min:1',
            //     'max:31',
            // ],

            // 'billing_due_day' => [
            //     'required',
            //     'integer',
            //     'min:1',
            //     'max:31',
            // ],
            // 'bank_name' => [
            //     'nullable',
            //     'string',
            //     'max:100',
            // ],

            // 'bank_account_name' => [
            //     'nullable',
            //     'string',
            //     'max:100',
            // ],

            // 'bank_account_number' => [
            //     'nullable',
            //     'string',
            //     'max:50',
            // ],
        ]);

        try {

            $settingService->update(
                subdomain: $tenant,
                data: $validated
            );

            return back()->with(
                'success',
                'Pengaturan berhasil diperbarui'
            );
        } catch (Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengaturan gagal diperbarui'
                );
        }
    }
}
