@extends('layouts.auth')

@section('title', 'Reset Password - JagaCost')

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
            <h1>Reset Password</h1>
            <p>Buat password baru untuk akun Anda.</p>
        </div>

        @if (session('error'))
            <div class="alert danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label for="email">Email</label>

                <div class="input-wrapper @error('email') input-error @enderror">
                    <i class="mdi mdi-email-outline"></i>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        placeholder="Masukkan email">
                </div>

                @error('email')
                    <span class="text-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="reset-password">Password Baru</label>

                <div class="input-wrapper @error('password') input-error @enderror">
                    <i class="mdi mdi-lock-outline"></i>

                    <input
                        type="password"
                        id="reset-password"
                        name="password"
                        placeholder="Masukkan password baru">

                    <i class="mdi mdi-eye-outline auth-eye" data-toggle="reset-password"></i>
                </div>

                @error('password')
                    <span class="text-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <div class="input-wrapper">
                    <i class="mdi mdi-lock-check-outline"></i>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru">

                    <i class="mdi mdi-eye-outline auth-eye" data-toggle="password_confirmation"></i>
                </div>
            </div>

            <x-button type="submit" class="w-full">
                Simpan Password Baru
            </x-button>
        </form>

    </div>
</section>
@endsection