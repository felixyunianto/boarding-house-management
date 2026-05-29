<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\ForgotPasswordService;
use Illuminate\Http\Request;
use Throwable;

class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function store(
        Request $request,
        ForgotPasswordService $forgotPasswordService
    ) {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $forgotPasswordService->sendResetLink(
                $request->email
            );

            return back()->with(
                'success',
                'Link reset password berhasil dikirim jika email terdaftar.'
            );
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Gagal mengirim link reset password.'
            );
        }
    }
}