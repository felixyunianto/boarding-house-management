@extends('layouts.auth')

@section('title', 'Aktivasi Akun - JagaKost')

@section('content')
<section class="invitation-page">
    <div class="invitation-card">

        <div class="invitation-brand">
            <div class="invitation-brand-icon">
                <i class="mdi mdi-home-city"></i>
            </div>

            <div>
                <h2>JagaKost</h2>
                <span>Kost Management</span>
            </div>
        </div>

        <div class="invitation-header">
            <h1>Aktivasi Akun</h1>
            <p>Buat password baru untuk mengaktifkan akun penghuni Anda.</p>
        </div>

        <form method="POST" action="{{ route('invitation.store', $invitation->token) }}">
            @csrf

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper @error('password') input-error @enderror">
                    <i class="mdi mdi-lock-outline"></i>

                    <input
                        type="password"
                        id="verification-password"
                        name="password"
                        placeholder="Masukkan password">

                    <i class="mdi mdi-eye-outline auth-eye" data-toggle="verification-password"></i>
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
                        placeholder="Ulangi password">

                    <i class="mdi mdi-eye-outline auth-eye" data-toggle="password_confirmation"></i>
                </div>
            </div>

            <x-button type="submit" class="w-full">
                Aktivasi Akun
            </x-button>
        </form>

    </div>
</section>
@endsection