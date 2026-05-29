<?php

namespace App\Repositories\Admin;

use App\Models\Tenant;
use App\Models\User;

class DashboardRepository
{
    public function getStats(): array
    {
        return [
            'total_owners' => User::query()->where('role', 'owner')->count(),
            'active_owners' => User::query()->where('role', 'owner')->where('status', 'active')->count(),
            'total_tenants' => Tenant::query()->count(),
            'active_tenants' => Tenant::query()->where('status', 'active')->count(),
            'inactive_tenants' => Tenant::query()->where('status', 'inactive')->count(),
        ];
    }

    public function getLatestOwners()
    {
        return User::query()->where('role', 'owner')->latest()->limit(5)->get();
    }

    public function getLatestTenants()
    {
        return Tenant::query()->with('owner')->latest()->limit(5)->get();
    }
}
