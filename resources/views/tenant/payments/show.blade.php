@extends('layouts.tenant')

@section('title', 'Detail Pembayaran')

@section('page_title', 'Detail Pembayaran')

@section('page_description')
Informasi lengkap pembayaran tagihan Anda.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Payment ID</span>
        <h2>{{ $payment->external_id }}</h2>
        <p>{{ $payment->bill->title ?? '-' }}</p>
    </div>

    <span class="badge {{ $payment->status === 'paid' ? 'success' : ( $payment->status === 'pending' ? 'warning' : 'danger' )}}">
        {{ ucfirst($payment->status) }}
    </span>
</div>

<div class="bill-detail-grid">
    <div class="bill-info-card main">
        <h3>Informasi Pembayaran</h3>

        <div class="bill-info-list">
            <div>
                <span>Invoice</span>
                <strong>
                    {{ $payment->bill->invoice_number ?? '-' }}
                </strong>
            </div>

            <div>
                <span>Metode Pembayaran</span>
                <strong>
                    {{ strtoupper($payment->payment_method ?? '-') }}
                </strong>
                <small>
                    {{ strtoupper($payment->gateway ?? '-') }}
                </small>
            </div>

            <div>
                <span>Kamar</span>
                <strong>
                    {{ $payment->bill->room->name ?? '-' }}
                </strong>
                <small>
                    {{ $payment->bill->room->description ?? '-' }}
                </small>
            </div>

            <div>
                <span>Status Pembayaran</span>
                <strong>
                    {{ ucfirst($payment->status) }}
                </strong>
            </div>

            <div>
                <span>Dibayar Pada</span>
                <strong>
                    {{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

    </div>

    <div class="bill-info-card amount">
        <span>Total Pembayaran</span>
        <strong>
            Rp {{ number_format($payment->amount, 0, ',', '.') }}
        </strong>

        @if (in_array($payment->status, ['expired', 'failed']))
        <form
            method="POST"
                    action="{{ route('tenant.bills.pay', [
                'tenant' => request()->route('tenant'),
                'bill' => $payment->bill_id
            ]) }}">

            @csrf
            <button
                type="submit"
                class="payment-action-btn">
                <i class="mdi mdi-refresh"></i>
                <span>
                    Bayar Ulang
                </span>
            </button>
        </form>

        @endif


        @if ($payment->status !== 'paid')
        <a
            href="{{ $payment->payment_url }}"
            class="payment-action-btn">
            <i class="mdi mdi-credit-card-outline"></i>
            <span>
                Lanjutkan Pembayaran
            </span>
        </a>
        @endif

        @if ($payment->status === 'paid')
        <a
            href="{{ route('tenant.payments.receipt', [
                    'tenant' => request()->route('tenant'),
                    'payment' => $payment->id
                ]) }}"
            class="invoice-download-btn">

            <i class="mdi mdi-download"></i>
            <span>Download Receipt</span>

        </a>
        @endif


    </div>

    <div class="bill-info-card">
        <span>Dibuat Pada</span>
        <strong>
            {{ $payment->created_at?->format('d M Y') }}
        </strong>
        <p>
            {{ $payment->created_at?->format('H:i') }}
        </p>
    </div>
</div>
@endsection