<?php

namespace App\Services\Auth;

use App\Repositories\Auth\UserRepository;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ForgotPasswordService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function sendResetLink(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            return;
        }

        Password::sendResetLink([
            'email' => $email,
        ]);
    }

    public function resetPassword(array $data): bool
    {
        $status = Password::reset(
            $data,
            function ($user, string $password) {
                $this->userRepository->updatePassword(
                    user: $user,
                    password: Hash::make($password),
                    rememberToken: Str::random(60)
                );

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET;
    }
}