@extends('layouts.tenant-owner')

@section('title', 'Detail Penghuni')

@section('page_title', 'Detail Penghuni')

@section('page_description')
Informasi lengkap data penghuni.
@endsection

@section('content')

<div class="resident-detail-actions">
    <x-button
        variant="outline"
        icon="mdi-pencil-outline"
        onclick="openModal('editResidentModal')">

        Edit Penghuni

    </x-button>

    @if ($resident->user->status !== 'active' || is_null($resident->user->email_verified_at))
    <x-button
        variant="outline-primary"
        icon="mdi-email-outline">
        Kirim Ulang Undangan
    </x-button>
    @endif

    @if ($resident->user->status !== 'inactive')
        <x-button
            variant="outline-danger"
            icon="mdi-account-off-outline"
            onclick="openModal('inactiveResidentModal')">

            Nonaktifkan Akun

        </x-button>
    @endif

    @if ($resident->user->status === 'inactive')
        <x-button
            variant="primary"
            icon="mdi-account-reactivate-outline"
            onclick="openModal('reactivateResidentModal')">
            Aktifkan Kembali
        </x-button>
    @endif
</div>

<div class="resident-profile-card">
    <div class="resident-profile-main">
        <div class="resident-avatar">
            {{ strtoupper(substr($resident->user->name ?? 'U', 0, 1)) }}
        </div>
        <div>
            <div class="resident-name-row">
                <h2>{{ $resident->user->name }}</h2>
                <span class="badge {{ $resident->user->status === 'active' ? 'success' : ($resident->user->status === 'pending' ? 'warning' : 'danger') }}">
                    {{ $resident->user->status === 'active' ? 'Aktif' : ($resident->user->status === 'pending' ? 'Pending' : 'Nonaktif') }}
                </span>
            </div>
            <p>
                <i class="mdi mdi-email-outline"></i>
                {{ $resident->user->email }}
            </p>
            <!-- <p>
                <i class="mdi mdi-card-account-details-outline"></i>
                RES-{{ str_pad($resident->user_id, 5, '0', STR_PAD_LEFT) }}
            </p> -->
        </div>
    </div>

    <div class="resident-profile-meta">
        <div>
            <span>Tanggal Check-in</span>
            <strong>{{ $resident->check_in?->format('d M Y') ?? '-' }}</strong>
        </div>
        <div>
            <span>Status Akun</span>
            <strong>{{ ucfirst($resident->user->status) }}</strong>
        </div>
        <div>
            <span>Verifikasi Email</span>
            <strong>
                {{ $resident->user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
            </strong>
        </div>
        <div>
            <span>Diverifikasi Pada</span>
            <strong>{{ $resident->user->email_verified_at?->format('d M Y, H:i') ?? '-' }}</strong>
        </div>
    </div>

</div>

<div class="resident-detail-grid">

    <div class="resident-card">
        <div class="resident-card-header">
            <div class="resident-card-icon">
                <i class="mdi mdi-bed-outline"></i>
            </div>

            <h3>Informasi Kamar</h3>
        </div>

        <div class="resident-room-content">
            <div class="resident-room-number">
                <strong>{{ $resident->room->name ?? '-' }}</strong>
                <span>Ditempati</span>
            </div>

            <div class="resident-info-list">
                <div>
                    <span>Harga Sewa</span>
                    <strong>Rp {{ number_format($resident->room->price ?? 0, 0, ',', '.') }} / bulan</strong>
                </div>

                <div>
                    <span>Tanggal Check-in</span>
                    <strong>{{ $resident->check_in?->format('d M Y') ?? '-' }}</strong>
                </div>

                <div>
                    <span>Status Kamar</span>
                    <span class="badge primary">Ditempati</span>
                </div>
            </div>
        </div>
    </div>

    <div class="resident-card">
        <div class="resident-card-header">
            <div class="resident-card-icon">
                <i class="mdi mdi-account-outline"></i>
            </div>

            <h3>Informasi Akun</h3>
        </div>

        <div class="resident-info-list">
            <div>
                <span>Email</span>
                <strong>{{ $resident->user->email }}</strong>
            </div>

            <div>
                <span>Status Akun</span>
                <span class="badge {{ $resident->user->status === 'active' ? 'success' : ($resident->user->status === 'pending' ? 'warning' : 'danger') }}">
                    {{ ucfirst($resident->user->status) }}
                </span>
            </div>

            <div>
                <span>Verifikasi Email</span>
                <span class="badge {{ $resident->user->email_verified_at ? 'success' : 'warning' }}">
                    {{ $resident->user->email_verified_at ? 'Terverifikasi' : 'Pending' }}
                </span>
            </div>
        </div>
    </div>

    <div class="resident-card">
        <div class="resident-card-header">
            <div class="resident-card-icon">
                <i class="mdi mdi-email-outline"></i>
            </div>

            <h3>Informasi Undangan</h3>
        </div>

        <div class="resident-info-list">
            <div>
                <span>Status Undangan</span>
                <span class="badge {{ $resident->user->email_verified_at ? 'success' : 'warning' }}">
                    {{ $resident->user->email_verified_at ? 'Diterima' : 'Pending' }}
                </span>
            </div>

            <div>
                <span>Email Undangan</span>
                <strong>{{ $resident->user->email }}</strong>
            </div>

            <div>
                <span>Diverifikasi Pada</span>
                <strong>{{ $resident->user->email_verified_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>
        </div>
    </div>

</div>


<!-- Edit Modal -->
<x-modal
    id="editResidentModal"
    title="Edit Penghuni"
    size="md"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('editResidentModal')"
    primaryText="Update"
    primaryOnclick="submitEditResidentForm()">

    <form
        id="editResidentForm"
        method="POST"
        action="{{ route('tenant-owner.residents.update', [
            'tenant' => request()->route('tenant'),
            'resident' => $resident->id
        ]) }}">

        @csrf
        @method('PUT')

        <div class="modal-section">
            <div class="modal-section-header">
                <h4>Informasi Penghuni</h4>
                <p>Ubah data dasar penghuni.</p>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="edit_name">Nama Lengkap</label>

                    <div class="input-wrapper @error('name') input-error @enderror">
                        <i class="mdi mdi-account-outline"></i>

                        <input
                            type="text"
                            id="edit_name"
                            name="name"
                            placeholder="Contoh: Budi Santoso"
                            value="{{ old('name', $resident->user->name) }}">
                    </div>

                    @error('name')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="edit_email">Email</label>

                    <div class="input-wrapper @error('email') input-error @enderror">
                        <i class="mdi mdi-email-outline"></i>

                        <input
                            type="email"
                            id="edit_email"
                            name="email"
                            placeholder="Contoh: budi@email.com"
                            value="{{ old('email', $resident->user->email) }}">
                    </div>

                    @error('email')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="modal-section">
            <div class="modal-section-header">
                <h4>Penempatan Kamar</h4>
                <p>Pindahkan penghuni ke kamar lain jika diperlukan.</p>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="edit_room_id">Kamar</label>

                    <div class="select-wrapper">
                        <select id="edit_room_id" name="room_id">
                            <option value="{{ $resident->room_id }}">
                                {{ $resident->room->name ?? '-' }} saat ini
                            </option>

                            @foreach ($availableRooms as $room)
                            <option
                                value="{{ $room->id }}"
                                @selected(old('room_id', $resident->room_id) == $room->id)>

                                {{ $room->name }}

                            </option>
                            @endforeach
                        </select>

                        <i class="mdi mdi-chevron-down"></i>
                    </div>

                    @error('room_id')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="edit_check_in">Tanggal Check-in</label>

                    <div class="input-wrapper @error('check_in') input-error @enderror">
                        <i class="mdi mdi-calendar-month-outline"></i>

                        <input
                            type="date"
                            id="edit_check_in"
                            name="check_in"
                            value="{{ old('check_in', $resident->check_in?->format('Y-m-d')) }}">
                    </div>

                    @error('check_in')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

    </form>

</x-modal>

<!-- Inactive Modal -->
@if ($resident->user->status !== 'inactive')
    <x-modal
    id="inactiveResidentModal"
    title="Checkout Penghuni"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('inactiveResidentModal')"
    primaryText="Checkout"
    primaryOnclick="submitInactiveResidentForm()">

    <form
        id="inactiveResidentForm"
        method="POST"
        action="{{ route('tenant-owner.residents.destroy', [
            'tenant' => request()->route('tenant'),
            'resident' => $resident->id
        ]) }}">

        @csrf
        @method('DELETE')

        <p class="modal-confirm-text">
            Checkout penghuni
            <strong>{{ $resident->user->name }}</strong> dari kamar
            <strong>{{ $resident->room->name ?? '-' }}</strong>?
        </p>

        <div class="form-group">
            <label for="check_out">Tanggal Checkout</label>

            <div class="input-wrapper @error('check_out') input-error @enderror">
                <i class="mdi mdi-calendar-month-outline"></i>

                <input
                    type="date"
                    id="check_out"
                    name="check_out"
                    value="{{ old('check_out', now()->format('Y-m-d')) }}">
            </div>

            @error('check_out')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="checkout_note">Catatan Checkout</label>

            <div class="input-wrapper textarea-wrapper @error('checkout_note') input-error @enderror">
                <textarea
                    id="checkout_note"
                    name="checkout_note"
                    placeholder="Contoh: Penghuni pindah kos / kontrak selesai">{{ old('checkout_note') }}</textarea>
            </div>

            @error('checkout_note')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <p class="modal-confirm-muted">
            Kamar akan berubah menjadi kosong dan penghuni tidak bisa login kembali.
        </p>
    </form>

</x-modal>

<script>
    function submitInactiveResidentForm() {
        document.getElementById('inactiveResidentForm').submit();
    }
</script>
@endif

<!-- Reactive Modal -->
@if ($resident->user->status === 'inactive')
    <x-modal
        id="reactivateResidentModal"
        title="Aktifkan Kembali Penghuni"
        size="md"
        secondaryText="Cancel"
        secondaryOnclick="closeModal('reactivateResidentModal')"
        primaryText="Aktifkan"
        primaryOnclick="submitReactivateResidentForm()">
        <form
            id="reactivateResidentForm"
            method="POST"
            action="{{ route('tenant-owner.residents.reactivate', [
                'tenant' => request()->route('tenant'),
                'resident' => $resident->user_id
            ]) }}">
            @csrf
            <div class="modal-section">
                <div class="modal-section-header">
                    <h4>Penempatan Kamar Baru</h4>
                    <p>
                        Pilih kamar untuk mengaktifkan kembali penghuni.
                    </p>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="reactivate_room_id">
                            Kamar
                        </label>
                        <div class="select-wrapper">
                            <select
                                id="reactivate_room_id"
                                name="room_id">
                                <option value="">
                                    Pilih Kamar
                                </option>
                                @foreach ($availableRooms as $room)

                                    <option value="{{ $room->id }}">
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

                    <div class="form-group">
                        <label for="reactivate_check_in">
                            Tanggal Check-in
                        </label>
                        <div class="input-wrapper">
                            <i class="mdi mdi-calendar-month-outline"></i>
                            <input
                                type="date"
                                id="reactivate_check_in"
                                name="check_in"
                                value="{{ now()->format('Y-m-d') }}">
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
        function submitReactivateResidentForm() {
            document.getElementById('reactivateResidentForm').submit();
        }
    </script>
@endif

<script>
    function submitEditResidentForm() {
        document.getElementById('editResidentForm').submit();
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
        openModal('editResidentModal');
    });
</script>
@endif

@if (
    $errors->has('check_out') ||
    $errors->has('checkout_note')
)
    <script>
        window.addEventListener('load', () => {
            openModal('inactiveResidentModal');
        });
    </script>
@endif

@endsection