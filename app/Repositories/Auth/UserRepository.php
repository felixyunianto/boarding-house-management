<?php

namespace App\Repositories\Auth;

use App\Models\User;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function updatePassword(User $user, string $password, string $rememberToken): void
    {
        $user->forceFill([
            'password' => $password,
            'remember_token' => $rememberToken,
        ])->save();
    }
}
