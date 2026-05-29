@extends('layouts.tenant-owner')

@section('title', 'Tagihan')

@section('page_title', 'Tagihan')

@section('page_description')
Kelola tagihan penghuni kos.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-receipt-text-outline" label="Total Tagihan" value="{{ $stats['total_bills'] ?? 0 }}" description="Semua tagihan terdaftar" />
    <x-status-card icon="mdi-alert-circle-outline" label="Belum Lunas" value="{{ $stats['unpaid_bills'] ?? 0 }}" description="Menunggu pembayaran" color="warning" />
    <x-status-card icon="mdi-check-circle-outline" label="Lunas" value="{{ $stats['paid_bills'] ?? 0 }}" description="Tagihan sudah dibayar" color="success" />
    <x-status-card icon="mdi-cash-multiple" label="Total Terutang" value="Rp {{ number_format($stats['total_unpaid_amount'] ?? 0, 0, ',', '.') }}" description="Total belum lunas" color="danger" />
</div>

<div class="table-card">

    <form
        method="GET"
        action="{{ route('tenant-owner.bills.index', ['tenant' => request()->route('tenant')]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Cari penghuni, kamar, atau periode..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <div class="toolbar-right">
            <div class="select-wrapper">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="unpaid" @selected(request('status')==='unpaid' )>Belum Lunas</option>
                    <option value="paid" @selected(request('status')==='paid' )>Lunas</option>
                    <option value="overdue" @selected(request('status')==='overdue' )>Terlambat</option>
                    <option value="cancelled" @selected(request('status')==='cancelled' )>Dibatalkan</option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            <x-button type="submit" variant="outline-primary" icon="mdi-filter-outline">
                Filter
            </x-button>

            @if (request('search') || request('status'))
            @php
                $resetUrl = route('tenant-owner.bills.index', [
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
                onclick="openModal('billModal')">

                Buat Tagihan

            </x-button>
        </div>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Penghuni</th>
                <th>Kamar</th>
                <th>Periode</th>
                <th>Jatuh Tempo</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bills as $bill)
            <tr>
                <td>
                    <div class="kost-info">
                        <div class="kost-icon">
                            {{ strtoupper(substr($bill->resident_user->name ?? 'U', 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $bill->resident_user->name ?? '-' }}</strong>
                            <span>{{ $bill->resident_user->email ?? '-' }}</span>
                        </div>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $bill->room->name ?? '-' }}</strong>
                        <span>{{ $bill->room->description ?? '-' }}</span>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>
                            {{ $bill->period_start?->translatedFormat('F Y') ?? '-' }}
                        </strong>

                        <span>
                            {{ $bill->period_start?->format('d M Y') ?? '-' }}
                            -
                            {{ $bill->period_end?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                </td>

                <td>
                    {{ $bill->due_date?->format('d M Y') ?? '-' }}
                </td>

                <td>
                    Rp {{ number_format($bill->amount, 0, ',', '.') }}
                </td>

                <td>
                    <span class="badge {{ $bill->status === 'paid' ? 'success' : ( $bill->status === 'overdue' ? 'danger' : ( $bill->status === 'cancelled' ? 'danger' : 'warning' ))}}">
                        {{ $bill->status === 'paid'? 'Lunas' : ( $bill->status === 'overdue' ? 'Terlambat' : ( $bill->status === 'cancelled' ? 'Dibatalkan' : 'Belum Lunas' ))}}
                    </span>
                </td>

                <td>
                    <a
                        href="{{ route('tenant-owner.bills.show', [
                                'tenant' => request()->route('tenant'),
                                'bill' => $bill->id
                            ]) }}"
                        class="open-btn">

                        Detail
                        <i class="mdi mdi-chevron-right"></i>

                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="data-table-empty">
                    Belum ada data tagihan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$bills" />

</div>

<!-- Form Modal -->
 <x-modal
    id="billModal"
    title="Buat Tagihan"
    size="md"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('billModal')"
    primaryText="Save"
    primaryOnclick="submitBillForm()">

    <form
        id="billForm"
        method="POST"
        action="{{ route('tenant-owner.bills.store', [
            'tenant' => request()->route('tenant')
        ]) }}">

        @csrf

        <div class="modal-section">
            <div class="modal-section-header">
                <h4>Informasi Tagihan</h4>
                <p>Pilih penghuni dan periode tagihan.</p>
            </div>

            <div class="form-grid">
                <div class="form-group form-grid-full">
                    <label for="room_user_id">Penghuni</label>

                    <div class="select-wrapper">
                        <select id="room_user_id" name="room_user_id">
                            <option value="">Pilih Penghuni</option>

                            @foreach ($activeResidents as $resident)
                                <option
                                    value="{{ $resident->id }}"
                                    data-amount="{{ $resident->room->price ?? 0 }}"
                                    @selected(old('room_user_id') == $resident->id)>

                                    {{ $resident->user->name ?? '-' }} - Kamar {{ $resident->room->name ?? '-' }}

                                </option>
                            @endforeach
                        </select>

                        <i class="mdi mdi-chevron-down"></i>
                    </div>

                    @error('room_user_id')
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
                            value="{{ old('period_start') }}">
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
                            value="{{ old('period_end') }}">
                    </div>

                    @error('period_end')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount_display">Nominal</label>

                    <div class="input-wrapper @error('amount') input-error @enderror">
                        <i class="mdi mdi-cash"></i>

                        <input
                            type="text"
                            id="amount_display"
                            class="currency-input"
                            data-target="amount"
                            placeholder="Rp 1.500.000"
                            value="{{ old('amount') ? 'Rp ' . number_format(old('amount'), 0, ',', '.') : '' }}">

                        <input
                            type="hidden"
                            id="amount"
                            name="amount"
                            value="{{ old('amount') }}">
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
                            value="{{ old('due_date') }}">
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
                            name="description"
                            placeholder="Contoh: Tagihan sewa kamar bulan Mei 2026">{{ old('description') }}</textarea>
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
    function submitBillForm() {
        document.getElementById('billForm').submit();
    }

    const residentSelect = document.getElementById('room_user_id');
    const amountDisplay = document.getElementById('amount_display');
    const amountInput = document.getElementById('amount');

    if (residentSelect && amountDisplay && amountInput) {
        residentSelect.addEventListener('change', () => {
            const selected = residentSelect.options[residentSelect.selectedIndex];
            const amount = selected.dataset.amount || '';

            amountInput.value = amount;

            amountDisplay.value = amount
                ? 'Rp ' + new Intl.NumberFormat('id-ID').format(amount)
                : '';
        });
    }
</script>

@if (
    $errors->has('room_user_id') ||
    $errors->has('period_start') ||
    $errors->has('period_end') ||
    $errors->has('amount') ||
    $errors->has('due_date') ||
    $errors->has('description')
)
    <script>
        window.addEventListener('load', () => {
            openModal('billModal');
        });
    </script>
@endif

@endsection