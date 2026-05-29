@extends('layouts.tenant-owner')

@section('title', 'Financial Reports')

@section('page_title', 'Financial Reports')

@section('page_description')
Laporan keuangan dan analisis bisnis kos.
@endsection

@section('content')

<div class="report-actions">
    <a
        href="{{ route('tenant-owner.reports.export.excel', [
                'tenant' => request()->route('tenant')
            ]) }}"
        class="report-export-btn excel">

        <i class="mdi mdi-microsoft-excel"></i>

        <span>
            Export Excel
        </span>

    </a>

    <a
        href="{{ route('tenant-owner.reports.export.pdf', [
                'tenant' => request()->route('tenant')
            ])}}"
        class="report-export-btn">

        <i class="mdi mdi-file-pdf-box"></i>

        <span>
            Export PDF
        </span>

    </a>

</div>

<div class="stat-grid">
    <x-status-card icon="mdi-cash-plus" label="Pemasukan" value="Rp {{ number_format($summary['revenue'] ?? 0, 0, ',', '.') }}" description="Total pemasukan" color="success" />

    <x-status-card icon="mdi-cash-minus" label="Pengeluaran" value="Rp {{ number_format($summary['expenses'] ?? 0, 0, ',', '.') }}" description="Total pengeluaran" color="danger" />

    <x-status-card icon="mdi-finance" label="Profit" value="Rp {{ number_format($summary['profit'] ?? 0, 0, ',', '.') }}" description="Keuntungan bersih" color="primary" />

    <x-status-card icon="mdi-alert-circle-outline" label="Overdue" value="Rp {{ number_format($summary['overdue'] ?? 0, 0, ',', '.') }}" description="Tagihan terlambat" color="warning" />
</div>

<div class="report-chart-grid">
    <div class="dashboard-card report-revenue-card">

        <div class="report-revenue-header">
            <div>
                <h3>Pendapatan</h3>
                <p>Ringkasan pendapatan {{ $revenueRange }} bulan terakhir</p>
            </div>

            <form method="GET" action="{{ route('tenant-owner.reports.index', ['tenant' => request()->route('tenant')]) }}">
                <div class="select-wrapper">
                    <select name="revenue_range" onchange="this.form.submit()">
                        <option value="6" @selected($revenueRange==6)>6 Bulan Terakhir</option>
                        <option value="12" @selected($revenueRange==12)>12 Bulan Terakhir</option>
                    </select>

                    <i class="mdi mdi-chevron-down"></i>
                </div>
            </form>
        </div>

        @php
        $totalRevenue = collect($revenueChart)->sum('total');
        $maxRevenue = max(collect($revenueChart)->pluck('total')->toArray() ?: [1]);
        @endphp

        <div class="report-revenue-total">
            <strong>
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </strong>

            <span>Total pendapatan</span>
        </div>

        <div
            class="report-bar-chart"
            style="--chart-count: {{ count($revenueChart) }};">

            @foreach ($revenueChart as $item)

            @php
            $height = $maxRevenue > 0
            ? max(round(($item['total'] / $maxRevenue) * 100), 8)
            : 8;
            @endphp

            <div class="report-bar-item">
                <div class="report-bar">
                    <span
                        class="{{ $item['active'] ? 'active' : '' }}"
                        style="--bar-height: {{ $height }}%;">
                    </span>
                </div>

                <small class="{{ $item['active'] ? 'active' : '' }}">
                    {{ $item['label'] }}
                </small>
            </div>

            @endforeach

        </div>

        <div class="report-revenue-note">
            <i class="mdi mdi-information-outline"></i>
            <span>Pendapatan berdasarkan pembayaran yang diterima.</span>
        </div>

    </div>

    <div class="dashboard-card report-revenue-card">

        <div class="report-revenue-header">
            <div>
                <h3>Pengeluaran</h3>
                <p>Ringkasan pengeluaran {{ $expenseRange }} bulan terakhir</p>
            </div>

            <form method="GET" action="{{ route('tenant-owner.reports.index', ['tenant' => request()->route('tenant')]) }}">
                <div class="select-wrapper">
                    <select name="expense_range" onchange="this.form.submit()">
                        <option value="6" @selected($expenseRange==6)>6 Bulan Terakhir</option>
                        <option value="12" @selected($expenseRange==12)>12 Bulan Terakhir</option>
                    </select>

                    <i class="mdi mdi-chevron-down"></i>
                </div>
            </form>
        </div>

        @php
        $totalExpense = collect($expenseChart)->sum('total');
        $maxExpense = max(collect($expenseChart)->pluck('total')->toArray() ?: [1]);
        @endphp

        <div class="report-revenue-total">
            <strong>
                Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </strong>

            <span>Total pengeluaran</span>
        </div>

        <div
            class="report-bar-chart"
            style="--chart-count: {{ count($expenseChart) }};">

            @foreach ($expenseChart as $item)

            @php
            $height = $maxExpense > 0
            ? max(round(($item['total'] / $maxExpense) * 100), 8)
            : 8;
            @endphp

            <div class="report-bar-item">
                <div class="report-bar expense">
                    <span
                        class="danger {{ $item['active'] ? 'active' : '' }}"
                        style="--bar-height: {{ $height }}%;">
                    </span>
                </div>

                <small class="{{ $item['active'] ? 'active' : '' }}">
                    {{ $item['label'] }}
                </small>
            </div>

            @endforeach

        </div>

        <div class="report-revenue-note">
            <i class="mdi mdi-information-outline"></i>
            <span>Pengeluaran operasional dan maintenance.</span>
        </div>

    </div>
</div>

<div class="dashboard-card">

    <div class="dashboard-card-header">
        <h3>Recent Transactions</h3>
    </div>

    <div class="dashboard-list">

        @forelse ($recentTransactions as $transaction)

        <div class="dashboard-list-item">

            <div class="dashboard-avatar {{ $transaction['type'] === 'income' ? 'success' : 'danger' }}">
                <i class="mdi {{ $transaction['type'] === 'income' ? 'mdi-arrow-down' : 'mdi-arrow-up' }}"></i>
            </div>

            <div class="dashboard-list-content">
                <strong>
                    {{ $transaction['title'] }}
                </strong>

                <span>
                    {{ $transaction['description'] }}
                </span>
            </div>

            <strong>
                Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
            </strong>

        </div>

        @empty

        <div class="dashboard-empty">
            Belum ada transaksi.
        </div>

        @endforelse

    </div>

</div>

@endsection