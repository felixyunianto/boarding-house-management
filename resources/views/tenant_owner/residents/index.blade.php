@extends('layouts.tenant-owner')

@section('title', 'Penghuni')

@section('page_title', 'Penghuni')

@section('page_description')
Kelola semua penghuni di kost Anda.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card
        icon="mdi-account-group"
        label="Total Penghuni"
        value="{{ $stats['total'] }}"
        description="Semua penghuni terdaftar" />

    <x-status-card
        icon="mdi-account-check-outline"
        label="Penghuni Aktif"
        value="{{ $stats['active'] }}"
        description="Sedang menempati kamar"
        color="success" />

    <x-status-card
        icon="mdi-bed"
        label="Kamar Terisi"
        value="{{ $stats['occupied_rooms'] }}"
        description="Kamar sedang ditempati"
        color="primary" />

    <x-status-card
        icon="mdi-bed-empty"
        label="Kamar Kosong"
        value="{{ $stats['available_rooms'] }}"
        description="Siap ditempati"
        color="warning" />
</div>

<div class="table-card">
    <form
        method="GET"
        action="{{ route('tenant-owner.residents.index', ['tenant' => request()->route('tenant')]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau email..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <div class="toolbar-right">
            <div class="select-wrapper">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(request('status')==='active' )>Aktif</option>
                    <option value="inactive" @selected(request('status')==='inactive' )>Nonaktif</option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            <x-button type="submit" variant="outline-primary" icon="mdi-filter-outline">
                Filter
            </x-button>

            @if (request('search') || request('status'))
            @php
            $resetUrl = route('tenant-owner.residents.index', [
            'tenant' => request()->route('tenant')
            ]);
            @endphp

            <x-button
                type="button"
                variant="outline"
                icon="mdi-refresh"
                onclick="window.location='{{ $resetUrl }}'">

                Reset

            </x-button>
            @endif

            <x-button
                type="button"
                icon="mdi-plus"
                onclick="openModal('residentModal')">

                Tambah Penghuni

            </x-button>
        </div>

    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Penghuni</th>
                <th>Kamar</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($residents as $resident)
            <tr>
                <td>
                    {{ $loop->iteration + ($residents->currentPage() - 1) * $residents->perPage() }}
                </td>

                <td>
                    <div class="kost-info">
                        <div class="kost-icon">
                            {{ strtoupper(substr($resident->user->name, 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $resident->user->name }}</strong>
                            <span>{{ $resident->user->email }}</span>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $resident->room->name ?? '-' }}</strong>
                        <span>{{ $resident->room->description ?? 'Belum ditempatkan' }}</span>
                    </div>
                </td>

                <td>
                    {{ optional($resident->check_in)->format('d M Y') ?? '-' }}
                </td>

                <td>
                    <span class="badge {{ $resident->user->status === 'active' ? 'success' : ( $resident->user->status === 'pending' ? 'warning' : 'danger') }}">
                        {{ $resident->user->status === 'active' ? 'Aktif' : ( $resident->user->status === 'pending' ? 'Pending' : 'Nonaktif' ) }}
                    </span>
                </td>

                <td>
                    <a
                        href="{{ route('tenant-owner.residents.show', [
                                'tenant' => request()->route('tenant'),
                                'resident' => $resident->id
                            ]) }}"
                        class="open-btn">

                        Detail
                        <i class="mdi mdi-chevron-right"></i>

                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="data-table-empty">
                    Belum ada data penghuni.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$residents" />

</div>

<x-modal
    id="residentModal"
    title="Tambah Penghuni"
    size="md"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('residentModal')"
    primaryText="Save"
    primaryOnclick="submitResidentForm()">

    <form
        id="residentForm"
        method="POST"
        action="{{ route('tenant-owner.residents.store', [
            'tenant' => request()->route('tenant')
        ]) }}">

        @csrf

        <div class="modal-section">

            <div class="modal-section-header">
                <h4>Informasi Penghuni</h4>

                <p>
                    Penghuni akan menerima email aktivasi akun.
                </p>
            </div>

            <div class="form-grid">

                {{-- NAME --}}
                <div class="form-group">

                    <label for="name">
                        Nama Lengkap
                    </label>

                    <div class="input-wrapper @error('name') input-error @enderror">

                        <i class="mdi mdi-account-outline"></i>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Contoh: Budi Santoso"
                            value="{{ old('name') }}">

                    </div>

                    @error('name')
                    <span class="text-error">
                        {{ $message }}
                    </span>
                    @enderror

                </div>

                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <div class="input-wrapper @error('email') input-error @enderror">

                        <i class="mdi mdi-email-outline"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Contoh: budi@email.com"
                            value="{{ old('email') }}">

                    </div>

                    @error('email')
                    <span class="text-error">
                        {{ $message }}
                    </span>
                    @enderror

                </div>

            </div>

        </div>

        <div class="modal-section">

            <div class="modal-section-header">
                <h4>Penempatan Kamar</h4>

                <p>
                    Pilih kamar yang akan ditempati penghuni.
                </p>
            </div>

            <div class="form-grid">

                {{-- ROOM --}}
                <div class="form-group">

                    <label for="room_id">
                        Kamar
                    </label>

                    <div class="select-wrapper">

                        <select
                            id="room_id"
                            name="room_id">

                            <option value="">
                                Pilih Kamar
                            </option>

                            @foreach ($availableRooms as $room)

                            <option
                                value="{{ $room->id }}"
                                @selected(old('room_id')==$room->id)>

                                {{ $room->name }}

                            </option>

                            @endforeach

                        </select>

                        <i class="mdi mdi-chevron-down"></i>

                    </div>

                    @error('room_id')
                    <span class="text-error">
                        {{ $message }}
                    </span>
                    @enderror

                </div>

                {{-- CHECK IN --}}
                <div class="form-group">

                    <label for="check_in">
                        Tanggal Masuk
                    </label>

                    <div class="input-wrapper @error('check_in') input-error @enderror">

                        <i class="mdi mdi-calendar-month-outline"></i>

                        <input
                            type="date"
                            id="check_in"
                            name="check_in"
                            value="{{ old('check_in') }}">

                    </div>

                    @error('check_in')
                    <span class="text-error">
                        {{ $message }}
                    </span>
                    @enderror

                </div>

            </div>

        </div>

    </form>

</x-modal>

<script>
    function submitResidentForm() {
        document.getElementById('residentForm').submit();
    }
</script>

@if (
$errors->has('name') ||
$errors->has('email') ||
$errors->has('room_id') ||
$errors->has('check_in')
)

<script>
    window.addEventListener('load', () => {
        openModal('residentModal');
    });
</script>

@endif

@endsection