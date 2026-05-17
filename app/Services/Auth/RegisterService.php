<?php

namespace App\Services\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterService
{
    public function __construct(
        protected UserRepository $userRepository,
    ) {}

    public function registerOwner(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->userRepository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'owner',
                'status' => 'active',
            ]);
        });
    }
}
