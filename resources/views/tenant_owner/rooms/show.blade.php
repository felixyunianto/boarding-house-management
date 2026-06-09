@extends('layouts.tenant-owner')

@section('title', 'Detail Kamar')

@section('page_title', 'Detail Kamar ' . $room->name)

@section('page_description')
Informasi lengkap kamar dan status hunian.
@endsection

@section('content')

<div class="room-detail-grid">
    <div class="room-detail-card main">
        <div class="room-detail-header">
            <div>
                <div class="room-detail-icon">
                    <i class="mdi mdi-door"></i>
                </div>
                <h2>{{ $room->name }}</h2>
                <p>
                    {{ $room->description ?? 'Belum ada deskripsi kamar.' }}
                </p>
            </div>
            <div class="room-detail-actions">
                <x-button
                    size="sm"
                    icon="mdi-pencil-outline"
                    onclick="openModal('editRoomModal')">
                    Edit
                </x-button>

                @if($room->status === 'inactive')
                <x-button
                    size="sm"
                    variant="outline-primary"
                    icon="mdi-check-outline"
                    onclick="openModal('activeRoomModal')">
                    Aktifkan
                </x-button>
                @else
                <x-button
                    size="sm"
                    variant="outline-danger"
                    icon="mdi-archive-outline"
                    onclick="openModal('inactiveRoomModal')">
                    Nonaktifkan
                </x-button>
                @endif

            </div>
        </div>

        <span class="badge {{ $room->status === 'available' ? 'success' : ($room->status === 'occupied' ? 'primary' : 'warning') }}">
            {{ $room->status === 'available'
                ? 'Kosong'
                : ($room->status === 'occupied'
                    ? 'Terisi'
                    : 'Maintenance') }}

        </span>
    </div>

    <div class="room-detail-card">
        <span>
            Harga Sewa
        </span>
        <strong>
            Rp {{ number_format($room->price, 0, ',', '.') }}
        </strong>
        <p>
            Per bulan
        </p>
    </div>

    <div class="room-detail-card">
        <span>
            Penghuni
        </span>
        <strong>
            -
        </strong>
        <p>
            Belum ditempati
        </p>
    </div>

    <div class="room-detail-card">
        <span>
            Dibuat Pada
        </span>
        <strong>
            {{ $room->created_at->format('d M Y') }}
        </strong>
        <p>
            Data kamar dibuat
        </p>
    </div>
</div>

<!-- ROOM HISTORY -->
<div class="room-history-card">
    <div class="room-history-header">
        <h3>Riwayat Penghuni</h3>
        <p>Daftar penghuni yang pernah menempati kamar ini.</p>
    </div>

    <div class="room-history-list">
        @forelse ($room->histories as $history)
        <div class="room-history-item">

            <div class="room-history-user">
                <div class="kost-icon">
                    {{ strtoupper(substr($history->user->name ?? 'U', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ $history->user->name ?? '-' }}</strong>
                    <span>{{ $history->user->email ?? '-' }}</span>
                </div>
            </div>

            <div class="room-history-meta">
                <div>
                    <span>Check-in</span>
                    <strong>{{ $history->check_in?->format('d M Y') ?? '-' }}</strong>
                </div>

                <div>
                    <span>Check-out</span>
                    <strong>{{ $history->check_out?->format('d M Y') ?? '-' }}</strong>
                </div>

                <div>
                    <span>Status</span>
                    <span class="badge {{ $history->status === 'active' ? 'success' : 'danger' }}">
                        {{ $history->status === 'active' ? 'Aktif' : 'Selesai' }}
                    </span>
                </div>
            </div>
        </div>

        @if ($history->checkout_note)
        <div class="room-history-note">
            {{ $history->checkout_note }}
        </div>
        @endif
        @empty
        <div class="dashboard-empty">
            Belum ada riwayat penghuni.
        </div>
        @endforelse
    </div>
</div>

<!-- Modal Edit -->
<x-modal
    id="editRoomModal"
    title="Edit Kamar"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('editRoomModal')"
    primaryText="Update"
    primaryOnclick="submitEditRoomForm()">

    <form
        id="editRoomForm"
        method="POST"
        action="{{ route('tenant-owner.rooms.update', [
            'tenant' => request()->route('tenant'),
            'room' => $room->id
        ]) }}">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nomor / Nama Kamar</label>

            <div class="input-wrapper @error('name', 'updateRoom') input-error @enderror">
                <i class="mdi mdi-door"></i>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $room->name) }}">
            </div>

            @error('name', 'updateRoom')
            <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="edit_price_display">Harga Sewa</label>

            <div class="input-wrapper @error('price', 'updateRoom') input-error @enderror">
                <i class="mdi mdi-cash"></i>

                <input
                    type="text"
                    id="edit_price_display"
                    class="currency-input"
                    data-target="edit_price"
                    placeholder="Contoh: Rp 1.500.000"
                    value="{{ old('price', $room->price) ? 'Rp ' . number_format(old('price', $room->price), 0, ',', '.') : '' }}">

                <input
                    type="hidden"
                    id="edit_price"
                    name="price"
                    value="{{ old('price', $room->price) }}">
            </div>

            @error('price', 'updateRoom')
            <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>

            <div class="select-wrapper">
                <select name="status" id="status">
                    <option value="available" @selected(old('status', $room->status) === 'available')>
                        Kosong
                    </option>
                    <option value="occupied" @selected(old('status', $room->status) === 'occupied')>
                        Terisi
                    </option>
                    <option value="maintenance" @selected(old('status', $room->status) === 'maintenance')>
                        Maintenance
                    </option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            @error('status', 'updateRoom')
            <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>

            <div class="input-wrapper textarea-wrapper @error('description', 'updateRoom') input-error @enderror">
                <textarea
                    name="description"
                    id="description"
                    placeholder="Tambahkan deskripsi kamar...">{{ old('description', $room->description) }}</textarea>
            </div>

            @error('description', 'updateRoom')
            <span class="text-error">{{ $message }}</span>
            @enderror
        </div>
    </form>
</x-modal>

<!-- Modal Delete -->
<x-modal
    id="inactiveRoomModal"
    title="Nonaktifkan Kamar"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('inactiveRoomModal')"
    primaryText="Nonaktifkan"
    primaryOnclick="submitInactiveRoomForm()">

    <form
        id="inactiveRoomForm"
        method="POST"
        action="{{ route('tenant-owner.rooms.destroy', [
            'tenant' => request()->route('tenant'),
            'room' => $room->id
        ]) }}">

        @csrf
        @method('DELETE')

        <p class="modal-confirm-text">
            Apakah Anda yakin ingin menonaktifkan kamar
            <strong>{{ $room->name }}</strong>?
        </p>

        <p class="modal-confirm-muted">
            Kamar tidak akan dihapus permanen, hanya disembunyikan dari kamar aktif.
        </p>
    </form>

</x-modal>

<!-- Modal Activate -->
<x-modal
    id="activeRoomModal"
    title="Aktifkan Kamar"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('activeRoomModal')"
    primaryText="Aktifkan"
    primaryOnclick="submitActiveRoomForm()">

    <form
        id="activeRoomForm"
        method="POST"
        action="{{ route('tenant-owner.rooms.activate', [
            'tenant' => request()->route('tenant'),
            'room' => $room->id
        ]) }}">

        @csrf

        <p class="modal-confirm-text">
            Apakah Anda yakin ingin aktifkan kamar
            <strong>{{ $room->name }}</strong>?
        </p>

    </form>

</x-modal>

<script>
    function submitActiveRoomForm() {
        document.getElementById('activeRoomForm').submit();
    }
</script>

<script>
    function submitInactiveRoomForm() {
        document.getElementById('inactiveRoomForm').submit();
    }
</script>

<script>
    function submitEditRoomForm() {
        document.getElementById('editRoomForm').submit();
    }
</script>

@if (
$errors->updateRoom->has('name') ||
$errors->updateRoom->has('price') ||
$errors->updateRoom->has('status') ||
$errors->updateRoom->has('description')
)

<script>
    window.addEventListener('load', () => {
        openModal('editRoomModal');
    });
</script>

@endif


@endsection