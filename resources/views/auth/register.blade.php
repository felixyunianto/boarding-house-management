@extends('layouts.guest')

@section('title', 'Register - JagaCost')

@section('content')
<section class="register-page">
    <div class="register-shell">
        <div class="register-info">
            <div class="register-logo">
                <div class="register-logo-icon">
                    <i class="mdi mdi-home-city"></i>
                </div>

                <div>
                    <h2>JagaCost</h2>
                    <span>Modern Kost Management</span>
                </div>
            </div>

            <div class="register-info-card">
                <div class="register-info-icon">
                    <i class="mdi mdi-shield-check"></i>
                </div>

                <h3>Kelola kost lebih mudah, aman, dan efisien.</h3>
                <p>Buat akun owner dan mulai digitalisasi bisnis kost Anda.</p>
            </div>
        </div>

        <div class="register-card">
            <div class="register-card-icon">
                <i class="mdi mdi-account-plus"></i>
            </div>

            <div class="register-header">
                <h1>Buat akun baru 👋</h1>
                <p>Daftar untuk mulai mengelola kost Anda dengan lebih mudah.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="auth-form-group">
                    <label>Nama Lengkap</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-account-outline"></i>
                        <input type="text" name="name" placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}">
                    </div>

                    @error('name')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label>Email</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-email-outline"></i>
                        <input type="email" name="email" placeholder="Masukkan email Anda" value="{{ old('email') }}">
                    </div>

                    @error('email')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label>Password</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-lock-outline"></i>
                        <input id="register-password" type="password" name="password" placeholder="Buat password Anda">
                        <i class="mdi mdi-eye-outline auth-eye" data-toggle="register-password"></i>
                    </div>

                    @error('password')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label>Konfirmasi Password</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-lock-outline"></i>
                        <input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="Ulangi password Anda">
                        <i class="mdi mdi-eye-outline auth-eye" data-toggle="register-password-confirmation"></i>
                    </div>
                </div>

                <x-button type="submit" class="register-submit">
                    Daftar Sekarang
                </x-button>
            </form>

            <div class="register-switch">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>

    </div>
</section>
@endsection