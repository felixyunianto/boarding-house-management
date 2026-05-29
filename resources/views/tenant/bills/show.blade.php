@extends('layouts.tenant')

@section('title', 'Detail Tagihan')

@section('page_title', 'Detail Tagihan')

@section('page_description')
    Detail tagihan dan informasi pembayaran.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Invoice</span>
        <h2>{{ $bill->invoice_number }}</h2>
        <p>{{ $bill->title }}</p>
    </div>

    <span class="badge {{
        $bill->status === 'paid'
            ? 'success'
            : (
                $bill->status === 'overdue'
                    ? 'danger'
                    : (
                        $bill->status === 'cancelled'
                            ? 'danger'
                            : 'warning'
                    )
            )
    }}">
        {{
            $bill->status === 'paid'
                ? 'Lunas'
                : (
                    $bill->status === 'overdue'
                        ? 'Terlambat'
                        : (
                            $bill->status === 'cancelled'
                                ? 'Dibatalkan'
                                : 'Belum Dibayar'
                        )
                )
        }}
    </span>
</div>

<div class="bill-detail-grid">
    <div class="bill-info-card main">
        <h3>Informasi Tagihan</h3>

        <div class="bill-info-list">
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

            <div>
                <span>Deskripsi</span>
                <strong>{{ $bill->description ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="bill-info-card amount">
        <span>Total Tagihan</span>

        <strong>
            Rp {{ number_format($bill->amount, 0, ',', '.') }}
        </strong>

        @if (in_array($bill->status, ['unpaid', 'overdue']))
            <form
                method="POST"
                action="{{ route('tenant.bills.pay', [
                    'tenant' => request()->route('tenant'),
                    'bill' => $bill->id
                ]) }}"
                style="margin-top: 24px; width: 100%;">

                @csrf

                <x-button type="submit" icon="mdi-credit-card-outline" fullWidth>
                    Bayar dengan Midtrans
                </x-button>
            </form>
        @endif

        <a
            href="{{ route('tenant.bills.invoice', [
                'tenant' => request()->route('tenant'),
                'bill' => $bill->id
            ]) }}"
            class="invoice-download-btn">

            <i class="mdi mdi-download"></i>

            <span>
                Download Invoice
            </span>

        </a>
    </div>

    <div class="bill-info-card">
        <span>Dibuat Pada</span>
        <strong>{{ $bill->created_at?->format('d M Y') }}</strong>
        <p>{{ $bill->created_at?->format('H:i') }}</p>
    </div>
</div>

@endsection