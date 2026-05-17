<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\RegisterService;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function __construct(
        protected RegisterService $registerService
    ) {}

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
        return view('auth.register', compact('features'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $this->registerService->registerOwner($request->all());

        return redirect('/login')
            ->with('success', 'Registrasi berhasil');
    }
}
