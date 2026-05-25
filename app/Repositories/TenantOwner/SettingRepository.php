<?php

namespace App\Repositories\TenantOwner;

use App\Models\Tenant;

class SettingRepository
{
    public function findBySubdomain(string $subdomain): Tenant
    {
        return Tenant::query()
            ->where('subdomain', $subdomain)
            ->firstOrFail();
    }

    public function update(int $id, array $data): void
    {
        Tenant::query()
            ->findOrFail($id)
            ->update($data);
    }
}
