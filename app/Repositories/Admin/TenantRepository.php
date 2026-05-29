<?php

namespace App\Repositories\Admin;

use App\Models\Tenant;

class TenantRepository
{
    public function paginate(int $perPage = 10)
    {
        return Tenant::query()
            ->with('owner')
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): Tenant
    {
        return Tenant::findOrFail($id);
    }

    public function findWithOwner(int $id): Tenant
    {
        return Tenant::query()
            ->with('owner')
            ->findOrFail($id);
    }

    public function update(int $id, array $data): void
    {
        Tenant::findOrFail($id)->update($data);
    }
}
