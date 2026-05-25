@extends('layouts.tenant-owner')

@section('title', 'Pengeluaran')

@section('page_title', 'Pengeluaran')

@section('page_description')
    Catat dan kelola biaya operasional kos.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-cash-minus" label="Total Pengeluaran" value="{{ $stats['total_expenses'] ?? 0 }}" description="Semua transaksi keluar" />
    <x-status-card icon="mdi-calendar-month-outline" label="Bulan Ini" value="Rp {{ number_format($stats['monthly_expenses'] ?? 0, 0, ',', '.') }}" description="Pengeluaran bulan ini" color="danger" />
    <x-status-card icon="mdi-tools" label="Maintenance" value="Rp {{ number_format($stats['maintenance_expenses'] ?? 0, 0, ',', '.') }}" description="Biaya perawatan" color="warning" />
    <x-status-card icon="mdi-lightning-bolt-outline" label="Utilities" value="Rp {{ number_format($stats['utility_expenses'] ?? 0, 0, ',', '.') }}" description="Listrik, air, internet" color="primary" />
</div>

<div class="table-card">

    <form
        method="GET"
        action="{{ route('tenant-owner.expenses.index', ['tenant' => request()->route('tenant')]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari judul atau deskripsi..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <div class="toolbar-right">
            <div class="select-wrapper">
                <select name="category">
                    <option value="">Semua Kategori</option>
                    <option value="maintenance" @selected(request('category') === 'maintenance')>Maintenance</option>
                    <option value="utility" @selected(request('category') === 'utility')>Utility</option>
                    <option value="room_repair" @selected(request('category') === 'room_repair')>Perbaikan Kamar</option>
                    <option value="other" @selected(request('category') === 'other')>Lainnya</option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            <x-button type="submit" variant="outline-primary" icon="mdi-filter-outline">
                Filter
            </x-button>

            @if (request('search') || request('category'))
                @php
                    $resetUrl = route('tenant-owner.expenses.index', [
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
                onclick="openModal('expenseModal')">

                Tambah Pengeluaran

            </x-button>
        </div>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Pengeluaran</th>
                <th>Kategori</th>
                <th>Kamar</th>
                <th>Tanggal</th>
                <th>Nominal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($expenses as $expense)
                <tr>
                    <td>
                        <div class="subdomain-cell">
                            <strong>{{ $expense->title }}</strong>
                            <span>{{ $expense->description ?? '-' }}</span>
                        </div>
                    </td>

                    <td>
                        <span class="badge warning">
                            {{ str_replace('_', ' ', ucfirst($expense->category)) }}
                        </span>
                    </td>

                    <td>
                        {{ $expense->room->name ?? '-' }}
                    </td>

                    <td>
                        {{ $expense->expense_date?->format('d M Y') ?? '-' }}
                    </td>

                    <td>
                        <strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="data-table-empty">
                        Belum ada data pengeluaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$expenses" />

</div>

<x-modal
    id="expenseModal"
    title="Tambah Pengeluaran"
    size="md"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('expenseModal')"
    primaryText="Save"
    primaryOnclick="submitExpenseForm()">

    <form
        id="expenseForm"
        method="POST"
        action="{{ route('tenant-owner.expenses.store', ['tenant' => request()->route('tenant')]) }}">

        @csrf

        <div class="modal-section">
            <div class="modal-section-header">
                <h4>Informasi Pengeluaran</h4>
                <p>Catat biaya operasional atau perbaikan kos.</p>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="category">Kategori</label>

                    <div class="select-wrapper">
                        <select id="category" name="category">
                            <option value="">Pilih Kategori</option>
                            <option value="maintenance" @selected(old('category') === 'maintenance')>Maintenance</option>
                            <option value="utility" @selected(old('category') === 'utility')>Utility</option>
                            <option value="room_repair" @selected(old('category') === 'room_repair')>Perbaikan Kamar</option>
                            <option value="other" @selected(old('category') === 'other')>Lainnya</option>
                        </select>

                        <i class="mdi mdi-chevron-down"></i>
                    </div>

                    @error('category')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="room_id">Kamar</label>

                    <div class="select-wrapper">
                        <select id="room_id" name="room_id">
                            <option value="">Tidak terkait kamar</option>

                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>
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

                <div class="form-group form-grid-full">
                    <label for="title">Judul</label>

                    <div class="input-wrapper @error('title') input-error @enderror">
                        <i class="mdi mdi-text-box-outline"></i>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="Contoh: Service AC Kamar A01"
                            value="{{ old('title') }}">
                    </div>

                    @error('title')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount_display">Nominal</label>

                    <div class="input-wrapper @error('amount') input-error @enderror">
                        <i class="mdi mdi-cash-minus"></i>

                        <input
                            type="text"
                            id="amount_display"
                            class="currency-input"
                            data-target="amount"
                            placeholder="Rp 250.000"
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
                    <label for="expense_date">Tanggal</label>

                    <div class="input-wrapper @error('expense_date') input-error @enderror">
                        <i class="mdi mdi-calendar-month-outline"></i>

                        <input
                            type="date"
                            id="expense_date"
                            name="expense_date"
                            value="{{ old('expense_date', now()->format('Y-m-d')) }}">
                    </div>

                    @error('expense_date')
                        <span class="text-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group form-grid-full">
                    <label for="description">Deskripsi</label>

                    <div class="input-wrapper textarea-wrapper @error('description') input-error @enderror">
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tambahkan catatan pengeluaran...">{{ old('description') }}</textarea>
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
    function submitExpenseForm() {
        document.getElementById('expenseForm').submit();
    }
</script>

@if (
    $errors->has('room_id') ||
    $errors->has('category') ||
    $errors->has('title') ||
    $errors->has('amount') ||
    $errors->has('expense_date') ||
    $errors->has('description')
)
    <script>
        window.addEventListener('load', () => {
            openModal('expenseModal');
        });
    </script>
@endif

@endsection