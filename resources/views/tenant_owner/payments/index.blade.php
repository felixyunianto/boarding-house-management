@extends('layouts.tenant-owner')

@section('title', 'Pembayaran')

@section('page_title', 'Pembayaran')

@section('page_description')
Riwayat pembayaran penghuni kos.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card
        icon="mdi-cash-multiple"
        label="Total Pembayaran"
        value="{{ $stats['total_payments'] ?? 0 }}"
        description="Semua pembayaran tercatat" />

    <x-status-card
        icon="mdi-check-circle-outline"
        label="Pembayaran Berhasil"
        value="{{ $stats['paid_payments'] ?? 0 }}"
        description="Pembayaran sukses"
        color="success" />

    <x-status-card
        icon="mdi-clock-outline"
        label="Pending"
        value="{{ $stats['pending_payments'] ?? 0 }}"
        description="Menunggu pembayaran"
        color="warning" />

    <x-status-card
        icon="mdi-currency-usd"
        label="Total Pemasukan"
        value="Rp {{ number_format($stats['total_paid_amount'] ?? 0, 0, ',', '.') }}"
        description="Pembayaran berhasil"
        color="primary" />
</div>

<div class="table-card">

    <form
        method="GET"
        action="{{ route('tenant-owner.payments.index', [
            'tenant' => request()->route('tenant')
        ]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari penghuni..."
                    value="{{ request('search') }}">
            </div>
        </div>

        <div class="toolbar-right">

            <div class="select-wrapper">
                <select name="status">
                    <option value="">Semua Status</option>

                    <option
                        value="paid"
                        @selected(request('status')==='paid' )>

                        Paid

                    </option>

                    <option
                        value="pending"
                        @selected(request('status')==='pending' )>

                        Pending

                    </option>

                    <option
                        value="failed"
                        @selected(request('status')==='failed' )>

                        Failed

                    </option>

                    <option
                        value="expired"
                        @selected(request('status')==='expired' )>

                        Expired

                    </option>

                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>

            <x-button
                type="submit"
                variant="outline-primary"
                icon="mdi-filter-outline">

                Filter

            </x-button>

            @if (request('search') || request('status'))

            @php
            $resetUrl = route(
            'tenant-owner.payments.index',
            [
            'tenant' => request()->route('tenant')
            ]
            );
            @endphp

            <x-button
                type="button"
                variant="outline"
                icon="mdi-refresh"
                onclick="window.location='{{ $resetUrl }}'">

                Reset

            </x-button>

            @endif

        </div>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Penghuni</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($payments as $payment)

            <tr>

                <td>
                    <div class="subdomain-cell">
                        <strong>
                            {{ $payment->bill->invoice_number ?? '-' }}
                        </strong>

                        <span>
                            {{ $payment->bill->title ?? '-' }}
                        </span>
                    </div>
                </td>

                <td>
                    <div class="kost-info">
                        <div class="kost-icon">
                            {{
                                    strtoupper(
                                        substr(
                                            $payment->resident_user->name ?? 'U',
                                            0,
                                            1
                                        )
                                    )
                                }}
                        </div>

                        <div>
                            <strong>
                                {{ $payment->resident_user->name ?? '-' }}
                            </strong>

                            <span>
                                {{ $payment->resident_user->email ?? '-' }}
                            </span>
                        </div>
                    </div>
                </td>

                <td>
                    <span class="payment-method">
                        {{
                                ucfirst(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $payment->payment_method ?? '-'
                                    )
                                )
                            }}
                    </span>
                </td>

                <td>
                    <strong class="payment-amount">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </strong>
                </td>

                <td>
                    <span class="badge
                            {{
                                $payment->status === 'paid'
                                    ? 'success'
                                    : (
                                        $payment->status === 'pending'
                                            ? 'warning'
                                            : 'danger'
                                    )
                            }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>

                <td>
                    {{
                            $payment->paid_at
                                ? $payment->paid_at->format('d M Y H:i')
                                : '-'
                        }}
                </td>

                <td>
                    <a
                        href="{{ route('tenant-owner.payments.show', [
                                'tenant' => request()->route('tenant'),
                                'payment' => $payment->id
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
                    Belum ada data pembayaran.
                </td>
            </tr>

            @endforelse

        </tbody>
    </table>

    <x-pagination :paginator="$payments" />

</div>

@endsection