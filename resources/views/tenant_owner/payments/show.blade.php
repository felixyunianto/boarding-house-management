@extends('layouts.tenant-owner')

@section('title', 'Detail Pembayaran')

@section('page_title', 'Detail Pembayaran')

@section('page_description')
Informasi lengkap pembayaran penghuni.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Payment ID</span>
        <h2>
            #PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
        </h2>
        <p>
            {{ $payment->bill->invoice_number ?? '-' }}
        </p>
    </div>

    <span class="badge {{ $payment->status === 'paid' ? 'success' : ( $payment->status === 'pending' ? 'warning' : 'danger' ) }}">
        {{ ucfirst($payment->status) }}
    </span>
</div>

<div class="bill-detail-grid">
    <div class="bill-info-card main">
        <h3>Informasi Pembayaran</h3>
        <div class="bill-info-list">
            <div>
                <span>Penghuni</span>
                <strong>
                    {{ $payment->resident_user->name ?? '-' }}
                </strong>
                <small>
                    {{ $payment->resident_user->email ?? '-' }}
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
                <span>Invoice</span>
                <strong>
                    {{ $payment->bill->invoice_number ?? '-' }}
                </strong>
                <small>
                    {{ $payment->bill->title ?? '-' }}
                </small>
            </div>

            <div>
                <span>Metode Pembayaran</span>
                <strong>
                    {{ ucfirst( str_replace( '_', ' ', $payment->payment_method ?? '-' ) )}}
                </strong>
            </div>

            <div>
                <span>Status</span>
                <strong>
                    {{ ucfirst($payment->status) }}
                </strong>
            </div>

            <div>
                <span>Tanggal Bayar</span>
                <strong>
                    {{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="bill-info-card amount">
        <span>Total Pembayaran</span>
        <strong>
            Rp {{ number_format($payment->amount, 0, ',', '.') }}
        </strong>
        <p>
            {{$payment->notes?? 'Tidak ada catatan pembayaran.'}}
        </p>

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