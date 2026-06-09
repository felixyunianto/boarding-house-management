@extends('layouts.admin')

@section('title', 'Detail Payment')

@section('page_title', 'Detail Payment')

@section('page_description')
    Detail transaksi pembayaran lintas tenant.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Payment ID</span>
        <h2>{{ $payment->external_id ?? '-' }}</h2>
        <p>{{ $payment->tenant_name ?? '-' }}</p>
    </div>

    <span class="badge {{
        $payment->status === 'paid'
            ? 'success'
            : (
                $payment->status === 'pending'
                    ? 'warning'
                    : 'danger'
            )
    }}">
        {{ ucfirst($payment->status ?? '-') }}
    </span>
</div>

<div class="bill-detail-grid">
    <div class="bill-info-card main">
        <h3>Informasi Payment</h3>

        <div class="bill-info-list">
            <div>
                <span>Kos</span>
                <strong>{{ $payment->tenant_name ?? '-' }}</strong>
                <small>{{ $payment->tenant_subdomain ?? '-' }}.jagacost.test</small>
            </div>

            <div>
                <span>Bill ID</span>
                <strong>{{ $payment->bill_id ?? '-' }}</strong>
            </div>

            <div>
                <span>Metode</span>
                <strong>{{ strtoupper($payment->payment_method ?? '-') }}</strong>
                <small>{{ strtoupper($payment->gateway ?? '-') }}</small>
            </div>

            <div>
                <span>Paid At</span>
                <strong>
                    {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y H:i') : '-' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="bill-info-card amount">
        <span>Total Payment</span>

        <strong>
            Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}
        </strong>
    </div>

    <div class="bill-info-card">
        <span>Dibuat Pada</span>

        <strong>
            {{ $payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('d M Y') : '-' }}
        </strong>

        <p>
            {{ $payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('H:i') : '-' }}
        </p>
    </div>
</div>

@endsection