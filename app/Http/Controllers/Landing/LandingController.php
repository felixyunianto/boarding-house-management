<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        $features = [
            [
                'image' => asset('images/landing/building.png'),
                'title' => "Manajemen Kamar",
                'description' => "Atur dan kelola kamar dengan mudah"
            ],
            [
                'image' => asset('images/landing/accountable.png'),
                'title' => "Data Penghuni",
                'description' => "Pantau penghuni dan history"
            ],
            [
                'image' => asset('images/landing/payment-gateway.png'),
                'title' => "Pembayaran Otomatis",
                'description' => "Catat tagihan dan pembayaran otomatis"
            ],
            [
                'image' => asset('images/landing/analysis.png'),
                'title' => "Laporan Real-Time",
                'description' => "Atur dan kelola kamar dengan mudah"
            ],
        ];

        $htws = [
            [
                'image' => asset('images/landing/htw-1.png'),
                'title' => "Daftarkan Kos Anda",
                'description' => "Isi nama kos & subdomain"
            ],
            [
                'image' => asset('images/landing/htw-2.png'),
                'title' => "Dashboard Siap Pakai",
                'description' => "Sistem otomatis dibuatkan"
            ],
            [
                'image' => asset('images/landing/htw-3.png'),
                'title' => "Kelola Kos Anda",
                'description' => "Atur kamar, penghuni & pembayaran"
            ]
        ];

        $pricing = [
            [
                'name' => 'Basic',
                'price_label' => 'GRATIS',
                'price' => 0,
                'period' => null,
                'features' => [
                    'Untuk 10 Kamar',
                    'Fitur Dasar',
                ],
                'button_text' => null,
                'highlight' => false,
            ],
            [
                'name' => 'Pro',
                'price_label' => 'Rp 49.000/bulan',
                'price' => 49000,
                'period' => 'monthly',
                'features' => [
                    'Unlimited Kamar',
                    'Laporan Lengkap',
                    'Prioritas Support',
                ],
                'button_text' => 'Mulai',
                'highlight' => true,
            ],
        ];

        $user = Auth::user();
        $role = session('role');

        return view('landing.index', compact('features', 'htws', 'pricing', 'user', 'role'));
    }
}
