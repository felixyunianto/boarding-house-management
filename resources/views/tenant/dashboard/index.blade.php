@extends('layouts.tenant')

@section('title', 'Dashboard')

@section('page_title', 'Dashboard')

@section('page_description')
Selamat datang kembali di portal penghuni.
@endsection

@section('content')

<div class="tenant-room-banner">
    <div>
        <span class="tenant-room-label">
            Kamar Aktif
        </span>
        <h2>
            {{ $room->room->name ?? '-' }}
        </h2>
        <p>
            {{ $room->room->description ?? 'Belum ada kamar aktif.' }}
        </p>
    </div>

    <div class="tenant-room-price">
        @if ($room?->room?->price)
        Rp {{ number_format($room->room->price, 0, ',', '.') }}
        <small>/ bulan</small>
        @endif
    </div>

</div>

@if ($nextBill)
    <div class="next-payment-banner">
        <div class="next-payment-content">
            <span class="next-payment-label">
                Tagihan Berikutnya
            </span>
            <h2>
                Rp {{ number_format($nextBill->amount, 0, ',', '.') }}
            </h2>
            <p>
                Jatuh tempo:
                {{ $nextBill->due_date?->format('d M Y') }}
            </p>
        </div>
        <a
            href="{{ route('tenant.bills.show', [
                'tenant' => request()->route('tenant'),
                'bill' => $nextBill->id
            ]) }}"
            class="next-payment-btn">
            Bayar Sekarang
        </a>
    </div>
@endif

<div class="stat-grid">
    <x-status-card
        icon="mdi-receipt-text-outline"
        label="Belum Dibayar"
        value="{{ $stats['unpaid_bills'] ?? 0 }}"
        description="Tagihan aktif"
        color="warning" />
    <x-status-card
        icon="mdi-alert-circle-outline"
        label="Terlambat"
        value="{{ $stats['overdue_bills'] ?? 0 }}"
        description="Butuh pembayaran"
        color="danger" />
    <x-status-card
        icon="mdi-check-circle-outline"
        label="Tagihan Lunas"
        value="{{ $stats['paid_bills'] ?? 0 }}"
        description="Pembayaran berhasil"
        color="success" />
    <x-status-card
        icon="mdi-cash-multiple"
        label="Total Pembayaran"
        value="Rp {{ number_format($stats['total_payments'] ?? 0, 0, ',', '.') }}"
        description="Total pembayaran"
        color="primary" />
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>
                Tagihan Terbaru
            </h3>
            <a
                href="{{ route('tenant.bills.index', [
                    'tenant' => request()->route('tenant')
                ]) }}">

                Lihat Semua
            </a>
        </div>

        <div class="dashboard-list">
            @forelse ($latestBills as $bill)
            <div class="dashboard-list-item">
                <div class="dashboard-avatar">
                    <i class="mdi mdi-receipt-text-outline"></i>
                </div>
                <div class="dashboard-list-content">
                    <strong>
                        {{ $bill->title }}
                    </strong>
                    <span>
                        {{ $bill->period_start?->translatedFormat('F Y') }}
                    </span>
                </div>
                <span class="badge {{$bill->status === 'paid'? 'success': ($bill->status === 'overdue'? 'danger': 'warning')}}">
                    {{ ucfirst($bill->status) }}
                </span>
            </div>
            @empty
            <div class="dashboard-empty">
                Belum ada tagihan.
            </div>
            @endforelse

        </div>

    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>
                Pembayaran Terakhir
            </h3>
        </div>

        @if ($latestPayment)
        <div class="payment-highlight">
            <div class="payment-highlight-icon">
                <i class="mdi mdi-check-circle-outline"></i>
            </div>
            <div>
                <strong>
                    Rp {{ number_format($latestPayment->amount, 0, ',', '.') }}
                </strong>
                <span>
                    {{ strtoupper($latestPayment->payment_method ?? '-') }}
                </span>
                <small>
                    {{ $latestPayment->paid_at?->format('d M Y H:i') }}
                </small>
            </div>
        </div>
        @else
        <div class="dashboard-empty">
            Belum ada pembayaran.
        </div>
        @endif

    </div>

</div>

@endsection