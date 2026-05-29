@extends('layouts.tenant')

@section('title', 'Profil Saya')

@section('page_title', 'Profil Saya')

@section('page_description')
    Kelola informasi akun dan password Anda.
@endsection

@section('content')

<div class="profile-grid">

    <div class="profile-card">

        <div class="profile-card-header">
            <h3>Informasi Akun</h3>
        </div>

        <form
            method="POST"
            action="{{ route('tenant.profile.update', [
                'tenant' => request()->route('tenant')
            ]) }}">

            @csrf
            @method('PUT')

            <div class="profile-avatar">

                <div class="profile-avatar-circle">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <strong>
                        {{ auth()->user()->name ?? 'Penghuni' }}
                    </strong>

                    <span>
                        Penghuni Aktif
                    </span>
                </div>

            </div>

            <div class="form-group">
                <label for="name">Nama Lengkap</label>

                <input
                    class='profile-input'
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    class='profile-input'
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}">
            </div>

            <div class="form-group">
                <label for="phone">No. Telepon</label>

                <input
                    class='profile-input'
                    type="text"
                    id="phone"
                    name="phone"
                    placeholder="Masukkan nomor telepon"
                    value="{{ old('phone', auth()->user()->phone) }}">
            </div>

            <button type="submit" class="profile-btn">
                <i class="mdi mdi-content-save-outline"></i>
                <span>Simpan Perubahan</span>
            </button>

        </form>

    </div>

    <div class="profile-card">

        <div class="profile-card-header">
            <h3>Ubah Password</h3>
        </div>

        <form
            method="POST"
            action="{{ route('tenant.profile.password', [
                'tenant' => request()->route('tenant')
            ]) }}">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Password Saat Ini</label>

                <input
                    class='profile-input'
                    type="password"
                    id="current_password"
                    name="current_password"
                    placeholder="Masukkan password saat ini">
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>

                <input
                    class='profile-input'
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <input
                    class='profile-input'
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="profile-btn password">
                <i class="mdi mdi-lock-reset"></i>
                <span>Update Password</span>
            </button>

        </form>

    </div>

</div>

@endsection