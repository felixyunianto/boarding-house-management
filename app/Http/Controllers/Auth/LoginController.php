<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        $features = [
            [
                "icon" => 'computer',
                "title" => 'Website kos profesional',
                "description" => "Punya website sendiri dalam hitungan detik."
            ],
            [
                "icon" => 'description',
                "title" => 'Kelola booking dengan mudah',
                "description" => "Booking otomatis dan terorganisir."
            ],
            [
                "icon" => 'payments',
                "title" => 'Kelola pembayaran',
                "description" => "Catat pembayaran dan riwayat transaksi"
            ],
            [
                "icon" => 'verified_user',
                "title" => 'Akses aman dimana saja',
                "description" => "Data aman, akses dari mana saja."
            ],

        ];

        return view('auth.login', compact('features'));
    }

    public function login(Request $request, AuthService $authService)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $result = $authService->login($request->only('email', 'password'));

        if (!$result->success) {
            return back()->withErrors([
                'email' => $result->message
            ]);
        }

        return redirect($result->redirect);
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect('/login');
    }
}
