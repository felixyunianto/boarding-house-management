@extends('layouts.guest')

@section('title', 'JagaCost - Manajemen Kost Modern')

@section('content')
<div class="landing-page">
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <span class="hero-badge">
                    SaaS Manajemen Kost Modern
                </span>

                <h1 class="hero-title">
                    Kelola bisnis kost lebih mudah, rapi, dan profesional.
                </h1>

                <p class="hero-description">
                    Pantau kamar, penghuni, tagihan, dan pembayaran dalam satu dashboard modern yang terintegrasi.
                </p>

                <div class="hero-actions">
                    <a href="" class="hero-btn-primary">
                        Mulai Sekarang
                    </a>

                    <a href="" class="hero-btn-secondary">
                        Login
                    </a>
                </div>
            </div>

            <div class="hero-preview">
                <img
                    src="{{ asset('assets/images/hero-dashboard.png') }}"
                    alt="Dashboard Preview"
                    class="hero-dashboard-image">
            </div>
        </div>
    </section>

    <!-- Trust -->
    <section class="trust-section">
        <div class="trust-container">
            <div class="trust-header">
                <span class="trust-badge">Dipercaya Owner Kost</span>
                <h2>
                    Sistem yang membantu pengelolaan kost jadi lebih rapi dan terukur.
                </h2>
                <p>
                    Cocok untuk owner yang ingin mengelola kamar, penghuni, tagihan, dan pembayaran dalam satu sistem.
                </p>
            </div>

            <div class="trust-stats">
                <div class="trust-stat">
                    <strong>120+</strong>
                    <span>Kamar Dikelola</span>
                </div>

                <div class="trust-stat">
                    <strong>98%</strong>
                    <span>Data Lebih Rapi</span>
                </div>

                <div class="trust-stat">
                    <strong>24/7</strong>
                    <span>Akses Dashboard</span>
                </div>

                <div class="trust-stat">
                    <strong>3x</strong>
                    <span>Lebih Efisien</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="feature-section" id="features">
        <div class="feature-container">

            <div class="feature-header">
                <span class="feature-badge">
                    Fitur Unggulan
                </span>
                <h2>
                    Semua yang Anda butuhkan untuk mengelola bisnis kost.
                </h2>
                <p>
                    Kelola kamar, penghuni, pembayaran, dan operasional kost dalam satu dashboard modern.
                </p>
            </div>

            <div class="feature-grid">
                <div class="feature-card feature-large">
                    <div class="feature-icon">
                        <i class="mdi mdi-home-city"></i>
                    </div>
                    <h3>Manajemen Kamar</h3>
                    <p>
                        Pantau status kamar, harga sewa, dan kapasitas dengan lebih terorganisir.
                    </p>
                    <div class="feature-preview preview-room">
                        <div class="room-mini-preview">
                            <div class="room-mini-table">
                                <div class="room-mini-header">
                                    <strong>Kamar</strong>
                                    <a href="#">Lihat Semua</a>
                                </div>
                                <div class="room-mini-row">
                                    <div>
                                        <strong>A-01</strong>
                                        <span>Kamar Standard</span>
                                    </div>
                                    <span class="room-badge success">Terisi</span>
                                    <strong>Rp1.200.000</strong>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </div>

                                <div class="room-mini-row">
                                    <div>
                                        <strong>A-02</strong>
                                        <span>Kamar Standard</span>
                                    </div>
                                    <span class="room-badge muted">Kosong</span>
                                    <strong>Rp1.200.000</strong>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </div>

                                <div class="room-mini-row">
                                    <div>
                                        <strong>A-03</strong>
                                        <span>Kamar Deluxe</span>
                                    </div>
                                    <span class="room-badge warning">Maintenance</span>
                                    <strong>Rp1.500.000</strong>
                                    <i class="mdi mdi-dots-vertical"></i>
                                </div>
                            </div>

                            <div class="room-occupancy-card">
                                <div class="occupancy-text">
                                    <span>Tingkat Hunian</span>
                                    <strong>82%</strong>
                                </div>

                                <div class="occupancy-divider"></div>

                                <div class="occupancy-chart">
                                    <svg viewBox="0 0 220 80" preserveAspectRatio="none">
                                        <path
                                            d="M0,55 C20,30 35,70 55,45 C80,15 95,65 120,40 C145,20 160,45 180,25 C195,10 210,12 220,5"
                                            fill="none"
                                            stroke="#6366F1"
                                            stroke-width="4"
                                            stroke-linecap="round" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-account-group"></i>
                    </div>
                    <h3>Data Penghuni</h3>
                    <p>
                        Simpan dan kelola data penghuni secara rapi dan aman.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-file-document"></i>
                    </div>
                    <h3>Tagihan Otomatis</h3>
                    <p>
                        Generate tagihan bulanan otomatis untuk setiap penghuni.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-cash-multiple"></i>
                    </div>
                    <h3>Pembayaran</h3>
                    <p>
                        Pantau histori pembayaran dan status tagihan penghuni.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="mdi mdi-chart-box"></i>
                    </div>
                    <h3>Laporan</h3>
                    <p>
                        Lihat laporan pendapatan dan statistik operasional kost.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Workflow -->
    <section class="workflow-section" id="workflow">
        <div class="workflow-container">
            <div class="workflow-header">
                <span class="workflow-badge">
                    Cara Kerja
                </span>
                <h2>
                    Mulai mengelola bisnis kost hanya dalam beberapa langkah.
                </h2>
                <p>
                    Setup tenant, kelola operasional, dan pantau seluruh aktivitas kost dalam satu sistem modern.
                </p>
            </div>

            <div class="workflow-grid">
                <div class="workflow-card">
                    <span class="workflow-number">
                        01
                    </span>
                    <div class="workflow-icon">
                        <i class="mdi mdi-domain"></i>
                    </div>
                    <h3>
                        Daftarkan Kost
                    </h3>
                    <p>
                        Buat tenant dan mulai setup bisnis kost Anda dengan cepat dan mudah.
                    </p>
                </div>

                <div class="workflow-card">
                    <span class="workflow-number">
                        02
                    </span>
                    <div class="workflow-icon">
                        <i class="mdi mdi-home-city"></i>
                    </div>
                    <h3>
                        Kelola Operasional
                    </h3>
                    <p>
                        Atur kamar, penghuni, tagihan, dan pembayaran dalam satu dashboard.
                    </p>
                </div>

                <div class="workflow-card">
                    <span class="workflow-number">
                        03
                    </span>
                    <div class="workflow-icon">
                        <i class="mdi mdi-chart-box"></i>
                    </div>
                    <h3>
                        Pantau Pendapatan
                    </h3>
                    <p>
                        Monitor pembayaran dan laporan operasional secara realtime.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <!-- <section id="pricing" class="pricing-section">
        <div class="pricing-container">

            <div class="pricing-header">
                <span class="pricing-badge">
                    Pricing
                </span>

                <h2>
                    Mulai gratis, upgrade kapan saja sesuai kebutuhan bisnis Anda.
                </h2>

                <p>
                    Kelola kost lebih rapi dan modern tanpa biaya setup yang rumit.
                </p>
            </div>

            <div class="pricing-grid two-column">

                {{-- FREE --}}
                <div class="pricing-card">

                    <span class="pricing-label">
                        Free
                    </span>

                    <div class="pricing-price">
                        Gratis
                    </div>

                    <p class="pricing-description">
                        Cocok untuk owner kost kecil yang baru mulai menggunakan sistem digital.
                    </p>

                    <ul class="pricing-features">
                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Maksimal 10 kamar
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Kelola penghuni
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Tagihan bulanan
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Histori pembayaran
                        </li>
                    </ul>

                    <a href="" class="pricing-button secondary">
                        Mulai Gratis
                    </a>

                </div>

                {{-- PRO --}}
                <div class="pricing-card featured">

                    <div class="pricing-popular">
                        Recommended
                    </div>

                    <span class="pricing-label">
                        Professional
                    </span>

                    <div class="pricing-price">
                        Rp49rb
                        <small>/bulan</small>
                    </div>

                    <p class="pricing-description">
                        Solusi lengkap untuk pengelolaan kost yang lebih profesional dan scalable.
                    </p>

                    <ul class="pricing-features">
                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Unlimited kamar
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Multi tenant management
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Laporan operasional
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Monitoring pembayaran
                        </li>

                        <li>
                            <i class="mdi mdi-check-circle"></i>
                            Priority support
                        </li>
                    </ul>

                    <a href="" class="pricing-button primary">
                        Upgrade Sekarang
                    </a>

                </div>

            </div>

        </div>
    </section> -->

    <!-- Final CTA -->
    <section class="final-cta-section">
        <div class="final-cta-container">
            <div class="final-cta-card">
                <div class="final-cta-content">
                    <span class="final-cta-badge">
                        Mulai Sekarang
                    </span>
                    <h2>
                        Kelola bisnis kost Anda lebih mudah dan profesional.
                    </h2>
                    <p>
                        Pantau kamar, penghuni, tagihan, dan pembayaran dalam satu dashboard modern.
                    </p>

                </div>
                <div class="final-cta-actions">
                    <a href="" class="final-cta-primary">
                        Daftar Gratis
                    </a>
                    <a href="" class="final-cta-secondary">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection