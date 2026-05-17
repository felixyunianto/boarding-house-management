@php
    $resetUrl = route('tenant-owner.rooms.index', [
        'tenant' => request()->route('tenant')
    ]);
@endphp

@extends('layouts.tenant-owner')

@section('title', 'Kelola Kamar')

@section('page_title', 'Kelola Kamar')

@section('page_description')
Pantau dan kelola seluruh kamar pada tenant ini.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card
        icon="mdi-bed"
        label="Total Kamar"
        value="{{ $stats['total'] }}"
        description="Semua kamar terdaftar" />

    <x-status-card
        icon="mdi-check-circle-outline"
        label="Kamar Terisi"
        value="{{ $stats['occupied'] }}"
        description="Sedang ditempati"
        color="success" />

    <x-status-card
        icon="mdi-bed-empty"
        label="Kamar Kosong"
        value="{{ $stats['available'] }}"
        description="Tersedia untuk penghuni"
        color="primary" />

    <x-status-card
        icon="mdi-tools"
        label="Maintenance"
        value="{{ $stats['maintenance'] }}"
        description="Dalam perbaikan"
        color="warning" />
</div>

<div class="table-card">
    <form
        method="GET"
        action="{{ route('tenant-owner.rooms.index', ['tenant' => request()->route('tenant')]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama kamar..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <div class="toolbar-right">
            <div class="select-wrapper">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="available" @selected(request('status')==='available' )>Kosong</option>
                    <option value="occupied" @selected(request('status')==='occupied' )>Terisi</option>
                    <option value="maintenance" @selected(request('status')==='maintenance' )>Maintenance</option>
                    <option value="inactive" @selected(request('status')==='inactive' )>Nonaktif</option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            <x-button
                type="submit"
                variant="outline-primary"
                icon="mdi-filter-outline">

                Filter

            </x-button>
            @if (request('search') || request('status'))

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
                onclick="openModal('roomModal')">

                Tambah Kamar

            </x-button>
        </div>

    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kamar</th>
                <th>Harga</th>
                <th>Penghuni</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($rooms as $room)
            <tr>
                <td>
                    <div class="kost-info">
                        <div class="kost-icon">
                            <i class="mdi mdi-door"></i>
                        </div>

                        <div>
                            <strong>{{ $room->name }}</strong>
                            <span class="room-description">
                                {{ $room->description ?? 'Belum ada deskripsi kamar.' }}
                            </span>
                        </div>
                    </div>
                </td>

                <td>
                    Rp {{ number_format($room->price, 0, ',', '.') }}
                </td>

                <td>
                    {{ $room->resident_user->name ?? '-' }}
                </td>

                <td>
                    <span class="badge
                            @if ($room->status === 'available') success
                            @elseif ($room->status === 'occupied') primary
                            @else warning
                            @endif">

                        @if ($room->status === 'available')
                        Kosong
                        @elseif ($room->status === 'occupied')
                        Terisi
                        @elseif ($room->status === 'occupied')
                        Maintenance
                        @else
                        Inactive
                        @endif
                    </span>
                </td>

                <td>
                    <a
                        href="{{ route('tenant-owner.rooms.show', [
                                'tenant' => request()->route('tenant'),
                                'room' => $room->id
                            ]) }}"
                        class="open-btn">

                        Detail
                        <i class="mdi mdi-chevron-right"></i>
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="data-table-empty">
                    Belum ada data kamar.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$rooms" />

</div>

<x-modal
    id="roomModal"
    title="Tambah Kamar"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('roomModal')"
    primaryText="Save"
    primaryOnclick="submitRoomForm()">

    <form
        id="roomForm"
        method="POST"
        action="{{ route('tenant-owner.rooms.store', request()->route('tenant')) }}">

        @csrf

        <!-- Room Name -->
        <div class="form-group">

            <label for="name">
                Nomor / Nama Kamar
            </label>

            <div class="input-wrapper @error('name', 'createRoom') input-error @enderror">

                <i class="mdi mdi-door"></i>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Contoh: A-01"
                    value="{{ old('name') }}">

            </div>

            @error('name', 'createRoom')
            <span class="text-error">
                {{ $message }}
            </span>
            @enderror

        </div>

        <!-- Price -->
        <div class="form-group">

            <label for="price_display">Harga Sewa</label>

            <div class="input-wrapper @error('price', 'createRoom') input-error @enderror">

                <i class="mdi mdi-cash"></i>

                <input
                    type="text"
                    id="price_display"
                    class="currency-input"
                    data-target="price"
                    placeholder="Contoh: Rp 1.500.000"
                    value="{{ old('price') ? 'Rp ' . number_format(old('price'), 0, ',', '.') : '' }}">

                <input
                    type="hidden"
                    id="price"
                    name="price"
                    value="{{ old('price') }}">

            </div>

            @error('price', 'createRoom')
            <span class="text-error">
                {{ $message }}
            </span>
            @enderror

        </div>

        <!-- Status -->
        <div class="form-group">

            <label for="status">
                Status
            </label>

            <div class="select-wrapper">
                <select
                    id="status"
                    name="status">
                    <option value="available">
                        Kosong
                    </option>
                    <option value="occupied">
                        Terisi
                    </option>

                    <option value="maintenance">
                        Maintenance
                    </option>

                </select>

                <i class="mdi mdi-chevron-down"></i>

            </div>

            @error('status', 'createRoom')
            <span class="text-error">
                {{ $message }}
            </span>
            @enderror

        </div>

        <!-- Description -->
        <div class="form-group">

            <label for="description">
                Deskripsi
            </label>

            <div class="input-wrapper textarea-wrapper @error('description', 'createRoom') input-error @enderror">

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Tambahkan deskripsi kamar...">{{ old('description') }}</textarea>

            </div>

            @error('description', 'createRoom')
            <span class="text-error">
                {{ $message }}
            </span>
            @enderror

        </div>

    </form>

</x-modal>

<script>
    function submitRoomForm() {
        document.getElementById('roomForm').submit();
    }
</script>

@if (
$errors->createRoom->has('name') ||
$errors->createRoom->has('price') ||
$errors->createRoom->has('status') ||
$errors->createRoom->has('description')
)

<script>
    window.addEventListener('load', () => {
        openModal('roomModal');
    });
</script>

@endif

@endsection