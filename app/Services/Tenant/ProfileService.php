<?php

namespace App\Services\Tenant;

use App\Repositories\Tenant\ProfileRepository;
use Illuminate\Support\Facades\Hash;
use Exception;

class ProfileService
{
    public function __construct(
        protected ProfileRepository $profileRepository
    ) {}

    public function update(int $userId, array $data): void
    {
        $this->profileRepository->update($userId, $data);
    }

    public function updatePassword(int $userId, string $currentPassword, string $newPassword): void
    {
        $user = $this->profileRepository->find($userId);

        if (! Hash::check($currentPassword, $user->password)) {
            throw new Exception(
                'Password saat ini tidak sesuai.'
            );
        }

        $this->profileRepository->update(
            $userId,
            [
                'password' => Hash::make($newPassword),
            ]
        );
    }
}
