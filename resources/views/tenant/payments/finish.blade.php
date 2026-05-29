@extends('layouts.tenant')

@section('title', 'Pembayaran Berhasil')

@section('content')

<div class="payment-status-page success">

    <div class="payment-status-icon">
        <i class="mdi mdi-check-circle"></i>
    </div>

    <h1>
        Pembayaran Berhasil
    </h1>

    <p>
        Terima kasih, pembayaran Anda telah berhasil diproses.
    </p>

    <a
        href="{{ route('tenant.payments.index', [
            'tenant' => request()->route('tenant')
        ]) }}"
        class="payment-status-btn">

        Lihat Riwayat Pembayaran

    </a>

</div>

@endsection