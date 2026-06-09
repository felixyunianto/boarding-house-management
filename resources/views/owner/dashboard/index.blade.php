@extends('layouts.owner')

@section('title', 'Dashboard Owner')

@section('page_title', 'Dashboard Owner')

@section('page_description')
    Kelola semua kos yang Anda miliki.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-home-city-outline" label="Total Kos" value="{{ $stats['total_tenants'] ?? 0 }}" description="Semua kos terdaftar" />

    <x-status-card icon="mdi-check-circle-outline" label="Kos Aktif" value="{{ $stats['active_tenants'] ?? 0 }}" description="Kos aktif" color="success" />

    <x-status-card icon="mdi-close-circle-outline" label="Kos Nonaktif" value="{{ $stats['inactive_tenants'] ?? 0 }}" description="Kos nonaktif" color="danger" />
</div>

<div class="owner-tenant-grid">
    @forelse ($tenants as $tenant)
        <div class="owner-tenant-card">
            <div class="owner-tenant-top">
                <div class="owner-tenant-avatar">
                    {{ strtoupper(substr($tenant->name ?? 'K', 0, 1)) }}
                </div>

                <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
                    {{ $tenant->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <div class="owner-tenant-body">
                <h3>
                    {{ $tenant->name }}
                </h3>
                <p>
                    {{ $tenant->address ?? 'Alamat belum diisi.' }}
                </p>
            </div>

            <div class="owner-tenant-stats">
                <div>
                    <strong>{{ $tenant->rooms_count }}</strong>
                    <span>Kamar</span>
                </div>
                <div>
                    <strong>{{ $tenant->residents_count }}</strong>
                    <span>Penghuni</span>
                </div>

                <div>
                    <strong>{{ $tenant->occupancy_rate }}%</strong>
                    <span>Occupancy</span>
                </div>
            </div>

            <a
                href="http://{{ $tenant->subdomain }}.jagacost.test:8080/owner/dashboard"
                class="owner-tenant-btn">

                <span>
                    Buka Dashboard
                </span>

                <i class="mdi mdi-arrow-right"></i>
            </a>
        </div>

    @empty
        <div class="dashboard-empty-card">
            <i class="mdi mdi-home-city-outline"></i>
            <h3>
                Belum ada kos
            </h3>
            <p>
                Tambahkan kos pertama Anda untuk mulai mengelola penghuni.
            </p>
        </div>
    @endforelse
</div>

@endsection