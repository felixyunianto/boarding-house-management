@extends('layouts.tenant-owner')

@section('title', 'Detail Tagihan')

@section('page_title', 'Detail Tagihan')

@section('page_description')
Informasi lengkap tagihan penghuni.
@endsection

@section('content')

<div class="bill-detail-actions">
    @if ($bill->status !== 'paid')
    <x-button
        variant="outline"
        icon="mdi-pencil-outline"
        onclick="openModal('editBillModal')">

        Edit

    </x-button>
    @endif

    @if ($bill->status !== 'paid' || $bill->status !== 'cancelled')
    <x-button
        variant="outline-primary"
        icon="mdi-check-circle-outline"
        onclick="openModal('markPaidBillModal')">

        Tandai Lunas

    </x-button>
    @endif

    @if ($bill->status === 'unpaid')
    <x-button
        variant="outline-danger"
        icon="mdi-close-circle-outline"
        onclick="openModal('cancelBillModal')">
        Batalkan
    </x-button>
    @endif
</div>

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Invoice</span>
        <h2>{{ $bill->invoice_number }}</h2>
        <p>{{ $bill->title }}</p>
    </div>

    <span class="badge {{ $bill->status === 'paid' ? 'success' : ($bill->status === 'overdue' ? 'danger' : ($bill->status === 'cancelled' ? 'danger' : 'warning')) }}">
        {{ $bill->status === 'paid' ? 'Lunas' : ($bill->status === 'overdue' ? 'Terlambat' : ($bill->status === 'cancelled' ? 'Dibatalkan' : 'Belum Lunas')) }}
    </span>
</div>

<div class="bill-detail-grid">
    <div class="bill-info-card main">
        <h3>Informasi Tagihan</h3>

        <div class="bill-info-list">
            <div>
                <span>Penghuni</span>
                <strong>{{ $bill->resident_user->name ?? '-' }}</strong>
                <small>{{ $bill->resident_user->email ?? '-' }}</small>
            </div>

            <div>
                <span>Kamar</span>
                <strong>{{ $bill->room->name ?? '-' }}</strong>
                <small>{{ $bill->room->description ?? '-' }}</small>
            </div>

            <div>
                <span>Periode</span>
                <strong>
                    {{ $bill->period_start?->format('d M Y') }}
                    -
                    {{ $bill->period_end?->format('d M Y') }}
                </strong>
            </div>

            <div>
                <span>Jatuh Tempo</span>
                <strong>{{ $bill->due_date?->format('d M Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="bill-info-card amount">
        <span>Total Tagihan</span>
        <strong>Rp {{ number_format($bill->amount, 0, ',', '.') }}</strong>
        <p>{{ $bill->description ?? 'Tidak ada deskripsi.' }}</p>
    </div>

    <div class="bill-info-card">
        <span>Dibuat Pada</span>
        <strong>{{ $bill->created_at?->format('d M Y') }}</strong>
        <p>{{ $bill->created_at?->format('H:i') }}</p>
    </div>
</div>

<!-- Approve Modal -->
<x-modal
    id="markPaidBillModal"
    title="Tandai Tagihan Lunas"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('markPaidBillModal')"
    primaryText="Tandai Lunas"
    primaryOnclick="submitMarkPaidBillForm()">

    <form
        id="markPaidBillForm"
        method="POST"
        action="{{ route('tenant-owner.bills.mark-paid', [
            'tenant' => request()->route('tenant'),
            'bill' => $bill->id
        ]) }}">

        @csrf
        @method('PATCH')

        <p class="modal-confirm-text">
            Apakah Anda yakin ingin menandai tagihan
            <strong>{{ $bill->invoice_number }}</strong>
            sebagai lunas?
        </p>

        <p class="modal-confirm-muted">
            Status tagihan akan berubah menjadi lunas dan tanggal pembayaran akan diisi otomatis.
        </p>
    </form>

</x-modal>

<!-- Cancel Modal -->
<x-modal
    id="cancelBillModal"
    title="Batalkan Tagihan"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('cancelBillModal')"
    primaryText="Batalkan Tagihan"
    primaryOnclick="submitCancelBillForm()">

    <form
        id="cancelBillForm"
        method="POST"
        action="{{ route('tenant-owner.bills.cancel', [
            'tenant' => request()->route('tenant'),
            'bill' => $bill->id
        ]) }}">

        @csrf
        @method('PATCH')

        <p class="modal-confirm-text">
            Apakah Anda yakin ingin membatalkan tagihan
            <strong>{{ $bill->invoice_number }}</strong>?
        </p>

        <p class="modal-confirm-muted">
            Tagihan yang dibatalkan tidak dapat ditandai lunas kembali.
        </p>

    </form>

</x-modal>

@if ($bill->status !== 'paid')

<x-modal
    id="editBillModal"
    title="Edit Tagihan"
    size="md"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('editBillModal')"
    primaryText="Update"
    primaryOnclick="submitEditBillForm()">

    <form
        id="editBillForm"
        method="POST"
        action="{{ route('tenant-owner.bills.update', [
            'tenant' => request()->route('tenant'),
            'bill' => $bill->id
        ]) }}">

        @csrf
        @method('PUT')

        <div class="modal-section">
            <div class="modal-section-header">
                <h4>Informasi Tagihan</h4>
                <p>Ubah detail tagihan sebelum pembayaran dilakukan.</p>
            </div>

            <div class="form-grid">
                <div class="form-group form-grid-full">
                    <label for="title">Judul Tagihan</label>

                    <div class="input-wrapper @error('title') input-error @enderror">
                        <i class="mdi mdi-receipt-text-outline"></i>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $bill->title) }}">
                    </div>

                    @error('title')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="period_start">Periode Mulai</label>

                    <div class="input-wrapper @error('period_start') input-error @enderror">
                        <i class="mdi mdi-calendar-start-outline"></i>

                        <input
                            type="date"
                            id="period_start"
                            name="period_start"
                            value="{{ old('period_start', $bill->period_start?->format('Y-m-d')) }}">
                    </div>

                    @error('period_start')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="period_end">Periode Selesai</label>

                    <div class="input-wrapper @error('period_end') input-error @enderror">
                        <i class="mdi mdi-calendar-end-outline"></i>

                        <input
                            type="date"
                            id="period_end"
                            name="period_end"
                            value="{{ old('period_end', $bill->period_end?->format('Y-m-d')) }}">
                    </div>

                    @error('period_end')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="edit_amount_display">Nominal</label>

                    <div class="input-wrapper @error('amount') input-error @enderror">
                        <i class="mdi mdi-cash"></i>

                        <input
                            type="text"
                            id="edit_amount_display"
                            class="currency-input"
                            data-target="edit_amount"
                            value="{{ old('amount', $bill->amount) ? 'Rp ' . number_format(old('amount', $bill->amount), 0, ',', '.') : '' }}">

                        <input
                            type="hidden"
                            id="edit_amount"
                            name="amount"
                            value="{{ old('amount', $bill->amount) }}">
                    </div>

                    @error('amount')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="due_date">Jatuh Tempo</label>

                    <div class="input-wrapper @error('due_date') input-error @enderror">
                        <i class="mdi mdi-calendar-clock-outline"></i>

                        <input
                            type="date"
                            id="due_date"
                            name="due_date"
                            value="{{ old('due_date', $bill->due_date?->format('Y-m-d')) }}">
                    </div>

                    @error('due_date')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label for="description">Deskripsi</label>

                    <div class="input-wrapper textarea-wrapper @error('description') input-error @enderror">
                        <textarea
                            id="description"
                            name="description">{{ old('description', $bill->description) }}</textarea>
                    </div>

                    @error('description')
                    <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </form>

</x-modal>

<script>
    function submitEditBillForm() {
        document.getElementById('editBillForm').submit();
    }
</script>

@endif

<script>
    function submitMarkPaidBillForm() {
        document.getElementById('markPaidBillForm').submit();
    }
</script>

<script>
    function submitCancelBillForm() {
        document.getElementById('cancelBillForm').submit();
    }
</script>

@endsection