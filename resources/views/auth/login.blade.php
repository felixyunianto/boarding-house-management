@extends('layouts.guest')

@section('title', 'Login - JagaKost')

@section('content')
<section class="login-page">
    <div
        class="login-shell">

        <div class="login-card">
            <div class="login-brand">
                <div class="login-brand-icon">
                    <i class="mdi mdi-home-city"></i>
                </div>

                <div>
                    <h2>JagaKost</h2>
                    <span>Modern Kost Management</span>
                </div>
            </div>

            <div class="login-header">
                <h1>Selamat datang kembali!</h1>
                <p>Login untuk melanjutkan ke dashboard Anda.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-form-group">
                    <label>Email</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-email-outline"></i>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan email Anda"
                            value="{{ old('email') }}">
                    </div>

                    @error('email')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-form-group">
                    <label>Password</label>

                    <div class="auth-input-wrapper">
                        <i class="mdi mdi-lock-outline"></i>

                        <input
                            id="login-password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda">

                        <i class="mdi mdi-eye-outline auth-eye" data-toggle="login-password"></i>
                    </div>

                    @error('password')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="login-extra">
                    <label>
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>

                    <a href="#">Lupa password?</a>
                </div>

                <x-button type="submit" class="login-submit">
                    Masuk
                </x-button>
            </form>

            <div class="login-switch">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>
    </div>
</section>
@endsection