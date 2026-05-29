@extends('layouts.tenant')

@section('title', 'Riwayat Pembayaran')

@section('page_title', 'Riwayat Pembayaran')

@section('page_description')
Semua riwayat pembayaran tagihan Anda.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-credit-card-outline" label="Total Pembayaran" value="{{ $stats['total'] ?? 0 }}" description="Semua transaksi" />
    <x-status-card icon="mdi-check-circle-outline" label="Berhasil" value="{{ $stats['paid'] ?? 0 }}" description="Pembayaran sukses" color="success" />
    <x-status-card icon="mdi-clock-outline" label="Pending" value="{{ $stats['pending'] ?? 0 }}" description="Menunggu pembayaran" color="warning" />
    <x-status-card icon="mdi-close-circle-outline" label="Gagal" value="{{ $stats['failed'] ?? 0 }}" description="Pembayaran gagal" color="danger" />
</div>

<div class="table-card">

    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Total</th>
                <th>Tanggal</th>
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
                            {{ $payment->external_id }}
                        </span>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>
                            {{ strtoupper($payment->payment_method ?? '-') }}
                        </strong>

                        <span>
                            {{ strtoupper($payment->gateway ?? '-') }}
                        </span>
                    </div>
                </td>

                <td>
                    <span class="badge {{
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
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>

                <td>
                    {{ $payment->created_at?->format('d M Y') }}
                </td>

                <td>
                    <a
                        href="{{ route('tenant.payments.show', [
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
                <td colspan="6" class="data-table-empty">
                    Belum ada riwayat pembayaran.
                </td>
            </tr>

            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$payments" />

</div>

@endsection