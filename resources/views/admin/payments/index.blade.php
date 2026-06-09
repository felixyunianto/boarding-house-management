@extends('layouts.admin')

@section('title', 'Global Payment Monitoring')

@section('page_title', 'Global Payment Monitoring')

@section('page_description')
Pantau seluruh transaksi pembayaran dari semua kos.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-cash-multiple" label="Total Revenue" value="Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}" description="Semua pembayaran sukses" color="success" />
    <x-status-card icon="mdi-swap-horizontal" label="Transactions" value="{{ $stats['total_transactions'] ?? 0 }}" description="Total transaksi" color="primary" />
    <x-status-card icon="mdi-clock-outline" label="Pending" value="{{ $stats['pending_payments'] ?? 0 }}" description="Menunggu pembayaran" color="warning" />
    <x-status-card icon="mdi-close-circle-outline" label="Failed" value="{{ $stats['failed_payments'] ?? 0 }}" description="Gagal / expired" color="danger" />
</div>

<div class="dashboard-card" style="margin-bottom:24px;">
    <div class="dashboard-card-header">
        <h3>Top Performing Kos</h3>
    </div>

    <div class="dashboard-list">
        @forelse ($topTenants as $tenant)
        <div class="dashboard-list-item">
            <div class="dashboard-avatar purple">
                {{ strtoupper(substr($tenant->tenant_name ?? 'K', 0, 1)) }}
            </div>

            <div class="dashboard-list-content">
                <strong>{{ $tenant->tenant_name }}</strong>
                <span>{{ $tenant->transactions }} transaksi • {{ $tenant->tenant_subdomain }}.jagacost.test</span>
            </div>

            <strong>
                Rp {{ number_format($tenant->total, 0, ',', '.') }}
            </strong>
        </div>
        @empty
        <div class="dashboard-empty">Belum ada pembayaran sukses.</div>
        @endforelse
    </div>
</div>

<div class="table-card">

    <table class="data-table">
        <thead>
            <tr>
                <th>Payment</th>
                <th>Kos</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($payments as $payment)
            <tr>
                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $payment->external_id ?? '-' }}</strong>
                        <span>Bill ID: {{ $payment->bill_id ?? '-' }}</span>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $payment->tenant_name ?? '-' }}</strong>
                        <span>{{ $payment->tenant_subdomain ?? '-' }}.jagacost.test</span>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>{{ strtoupper($payment->payment_method ?? '-') }}</strong>
                        <span>{{ strtoupper($payment->gateway ?? '-') }}</span>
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
                        {{ ucfirst($payment->status ?? '-') }}
                    </span>
                </td>

                <td>
                    <strong>
                        Rp {{ number_format($payment->amount ?? 0, 0, ',', '.') }}
                    </strong>
                </td>

                <td>
                    {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y H:i') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="data-table-empty">
                    Belum ada transaksi pembayaran.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection