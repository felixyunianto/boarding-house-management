<?php

namespace App\Services\Auth;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function login(array $data)
    {
        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user) {
            return (object) [
                'success' => false,
                'message' => 'Email tidak ditemukan'
            ];
        }

        /**
         * TENANT ACTIVATION
         */
        if (
            $user->role === 'tenant' && is_null($user->password)
        ) {
            return (object) [
                'success' => false,
                'message' => 'Akun belum diaktivasi. Silakan cek email undangan Anda.'
            ];
        }

        /**
         * PASSWORD VALIDATION
         */
        if (!Hash::check($data['password'], $user->password)) {
            return (object) [
                'success' => false,
                'message' => 'Password salah'
            ];
        }

        /**
         * ACCOUNT STATUS
         */
        if ($user->status !== 'active') {
            return (object) [
                'success' => false,
                'message' => 'Akun tidak / belum aktif'
            ];
        }

        /**
         * EMAIL VERIFICATION
         */
        if ($user->role === 'tenant' && is_null($user->email_verified_at)) {
            return (object) [
                'success' => false,
                'message' => 'Email belum diverifikasi'
            ];
        }

        Auth::login($user);

        request()->session()->regenerate();
        
        session([
            'role' => $user->role,
            'subdomain' => $user->tenants->first()
        ]);

        return (object) [
            'success' => true,
            'redirect' => $this->redirectByRole($user)
        ];
    }

    private function redirectByRole($user)
    {
        $mainDomain = config('app.url');

        return match ($user->role) {
            'super_admin' => $mainDomain . '/admin/dashboard',
            'owner' => $mainDomain . '/dashboard',
            'tenant' => $this->redirectTenant($user),
            default => $mainDomain . '/login',
        };
    }

    private function redirectTenant($user): string
    {
        $tenant = $user->tenants->first();

        if (!$tenant) {
            return config('app.url') . '/login';
        }

        return 'http://' . $tenant->subdomain . '.jagacost.test:8080/dashboard';
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();
    }
}
