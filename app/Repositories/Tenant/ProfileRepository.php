<?php

namespace App\Repositories\Tenant;

use App\Models\User;

class ProfileRepository
{
    public function find(int $id): User
    {
        return User::findOrFail($id);
    }

    public function update(int $id, array $data): void
    {
        User::findOrFail($id)->update($data);
    }
}
