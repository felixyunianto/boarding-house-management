<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\ForgotPasswordService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Throwable;

class ResetPasswordController extends Controller
{
    public function create(string $token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function store(
        Request $request,
        ForgotPasswordService $forgotPasswordService
    ) {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        try {
            $status = $forgotPasswordService->resetPassword(
                data: $request->only([
                    'token',
                    'email',
                    'password',
                    'password_confirmation',
                ])
            );

            if (! $status) {
                return back()->with(
                    'error',
                    'Token tidak valid atau sudah kedaluwarsa.'
                );
            }

            return redirect()
                ->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login.');
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Gagal reset password.'
            );
        }
    }
}