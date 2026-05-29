@extends('layouts.tenant-owner')

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-cash-multiple" label="Pemasukan Bulan Ini" value="Rp {{ number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.') }}" description="Pembayaran bulan ini" color="success" />
    <x-status-card icon="mdi-receipt-clock-outline" label="Belum Dibayar" value="Rp {{ number_format($stats['unpaid_amount'] ?? 0, 0, ',', '.') }}" description="Total tagihan unpaid" color="warning" />
    <x-status-card icon="mdi-alert-circle-outline" label="Terlambat" value="Rp {{ number_format($stats['overdue_amount'] ?? 0, 0, ',', '.') }}" description="Total tagihan overdue" color="danger" />
    <x-status-card icon="mdi-door" label="Total Kamar" value="{{ $stats['total_rooms'] ?? 0 }}" description="Semua kamar terdaftar" />
    <x-status-card icon="mdi-bed" label="Kamar Terisi" value="{{ $stats['occupied_rooms'] ?? 0 }}" description="Sedang ditempati" color="success" />
    <x-status-card icon="mdi-bed-empty" label="Kamar Kosong" value="{{ $stats['available_rooms'] ?? 0 }}" description="Belum ditempati" color="warning" />
    <x-status-card icon="mdi-account-check-outline" label="Penghuni Aktif" value="{{ $stats['active_residents'] ?? 0 }}" description="Penghuni aktif" color="primary" />
    <x-status-card icon="mdi-account-clock-outline" label="Penghuni Pending" value="{{ $stats['pending_residents'] ?? 0 }}" description="Menunggu aktivasi" color="danger" />
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>Revenue 6 Bulan Terakhir</h3>
        </div>

        @php
        $maxRevenue = max(collect($monthlyRevenueChart)->pluck('total')->toArray() ?: [1]);
        @endphp

        <div class="report-bar-chart" style="--chart-count: {{ count($monthlyRevenueChart) }};">
            @foreach ($monthlyRevenueChart as $item)
            @php
            $height = $maxRevenue > 0
            ? max(round(($item['total'] / $maxRevenue) * 100), 8)
            : 8;
            @endphp

            <div class="report-bar-item">
                <div class="report-bar">
                    <span class="{{ $item['active'] ? 'active' : '' }}" style="--bar-height: {{ $height }}%;"></span>
                </div>

                <small class="{{ $item['active'] ? 'active' : '' }}">
                    {{ $item['label'] }}
                </small>
            </div>
            @endforeach
        </div>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>Pembayaran Terbaru</h3>
            <a href="{{ route('tenant-owner.payments.index', ['tenant' => request()->route('tenant')]) }}">
                Lihat semua
            </a>
        </div>

        <div class="dashboard-list">
            @forelse ($latestPayments as $payment)
            <div class="dashboard-list-item">
                <div class="dashboard-avatar success">
                    <i class="mdi mdi-cash-check"></i>
                </div>

                <div class="dashboard-list-content">
                    <strong>
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </strong>

                    <span>
                        {{ $payment->bill->invoice_number ?? '-' }}
                    </span>
                </div>

                <span class="badge success">
                    Paid
                </span>
            </div>
            @empty
            <div class="dashboard-empty">
                Belum ada pembayaran.
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>Aktivitas Terbaru</h3>
            <!-- <a href="#">Lihat semua</a> -->
        </div>

        <div class="dashboard-timeline">
            @forelse ($activities ?? [] as $activity)
            <div class="dashboard-timeline-item">
                <div class="dashboard-timeline-icon">
                    <i class="mdi {{ $activity['icon'] }}"></i>
                </div>

                <div>
                    <strong>{{ $activity['title'] }}</strong>
                    <span>{{ $activity['description'] }}</span>
                </div>

                <small>{{ $activity['time'] }}</small>
            </div>
            @empty
            <div class="dashboard-empty">
                Belum ada aktivitas terbaru.
            </div>
            @endforelse
        </div>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h3>Penghuni Terbaru</h3>
            <a href="{{ route('tenant-owner.residents.index', ['tenant' => request()->route('tenant')]) }}">Lihat semua</a>
        </div>

        <div class="dashboard-list">
            @forelse ($latestResidents as $resident)
            <div class="dashboard-list-item">
                <div class="dashboard-avatar">
                    {{ strtoupper(substr($resident->user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="dashboard-list-content">
                    <strong>{{ $resident->user->name ?? '-' }}</strong>
                    <span>{{ $resident->user->email ?? '-' }}</span>
                </div>

                <span class="badge {{ $resident->user->status === 'active' ? 'success' : 'warning' }}">
                    {{ $resident->user->status === 'active' ? 'Aktif' : 'Pending' }}
                </span>

                <span class="dashboard-room">
                    Kamar {{ $resident->room->name ?? '-' }}
                </span>
            </div>
            @empty
            <div class="dashboard-empty">
                Belum ada penghuni terbaru.
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="dashboard-card occupancy-card">
    <div class="dashboard-card-header">
        <h3>Tingkat Hunian</h3>
    </div>

    <div class="occupancy-content">
        <div class="occupancy-summary">
            <div class="occupancy-bar">
                <div class="occupancy-progress" style="--width: {{ $stats['occupancy_rate'] ?? 0 }}%;"></div>
            </div>

            <strong>{{ $stats['occupancy_rate'] ?? 0 }}%</strong>

            <p>
                {{ $stats['occupied_rooms'] ?? 0 }} dari {{ $stats['total_rooms'] ?? 0 }} kamar terisi
            </p>
        </div>

        <div class="occupancy-chart-placeholder">
            <span>Grafik hunian akan ditampilkan di sini</span>
        </div>
    </div>
</div>

@endsection