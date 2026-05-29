@extends('layouts.auth')

@section('title', 'Lupa Password - JagaCost')

@section('content')
<section class="invitation-page">
    <div class="invitation-card">

        <div class="invitation-brand">
            <div class="invitation-brand-icon">
                <i class="mdi mdi-home-city"></i>
            </div>

            <div>
                <h2>JagaCost</h2>
                <span>Kost Management</span>
            </div>
        </div>

        <div class="invitation-header">
            <h1>Lupa Password</h1>
            <p>Masukkan email akun Anda untuk menerima link reset password.</p>
        </div>

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <div class="input-wrapper @error('email') input-error @enderror">
                    <i class="mdi mdi-email-outline"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email akun">
                </div>

                @error('email')
                    <span class="text-error">{{ $message }}</span>
                @enderror
            </div>

            <x-button type="submit" class="w-full">
                Kirim Link Reset
            </x-button>
        </form>

        <div class="auth-footer" style="margin-top: 8px !important; text-align:center; font-size: 14px">
            <a href="{{ route('login') }}">
                Kembali ke Login
            </a>
        </div>

    </div>
</section>
@endsection