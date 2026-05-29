<?php

namespace App\Repositories\Admin;

use App\Models\User;

class OwnerRepository
{
    public function paginate(int $perPage = 10)
    {
        return User::query()->where('role', 'owner')->latest()->paginate($perPage);
    }

    public function find(int $id): User
    {
        return User::query()->where('role', 'owner')->findOrFail($id);
    }

    public function findWithTenants(int $id): User
    {
        return User::query()->where('role', 'owner')->with('tenants')->findOrFail($id);
    }

    public function update(int $id, array $data): void
    {
        User::query()->where('role', 'owner')->findOrFail($id)->update($data);
    }
}
