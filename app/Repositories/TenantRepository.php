<?php

namespace App\Repositories;

use App\Models\Tenant;
use Illuminate\Contracts\Pagination\Paginator;

class TenantRepository
{
    public function paginateByOwner(
        int $ownerId,
        int $perPage = 10
    ): Paginator {
        return Tenant::where('owner_id', $ownerId)
            ->latest()
            ->simplePaginate($perPage);
    }

    public function create(array $data)
    {
        return Tenant::create($data);
    }

    public function findBySubdomain(string $subdomain)
    {
        return Tenant::where('subdomain', $subdomain)->first();
    }
}
