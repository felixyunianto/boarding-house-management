@extends('layouts.admin')

@section('title', 'Dashboard Super Admin')

@section('page_title', 'Dashboard Super Admin')

@section('page_description')
    Monitor seluruh owner dan tenant JagaCost.
@endsection

@section('content')

<div class="stat-grid">

    <x-status-card
        icon="mdi-account-group-outline"
        label="Total Owner"
        value="{{ $stats['total_owners'] ?? 0 }}"
        description="Semua owner terdaftar" />

    <x-status-card
        icon="mdi-check-circle-outline"
        label="Owner Aktif"
        value="{{ $stats['active_owners'] ?? 0 }}"
        description="Owner aktif"
        color="success" />

    <x-status-card
        icon="mdi-home-city-outline"
        label="Total Kos"
        value="{{ $stats['total_tenants'] ?? 0 }}"
        description="Semua tenant/kos" />

    <x-status-card
        icon="mdi-office-building-outline"
        label="Kos Aktif"
        value="{{ $stats['active_tenants'] ?? 0 }}"
        description="Tenant aktif"
        color="success" />

</div>

<div class="admin-dashboard-grid">

    <div class="dashboard-card">

        <div class="dashboard-card-header">
            <h3>Owner Terbaru</h3>
        </div>

        <div class="dashboard-list">

            @forelse ($latestOwners as $owner)

                <div class="dashboard-list-item">

                    <div class="dashboard-avatar">
                        {{ strtoupper(substr($owner->name ?? 'O', 0, 1)) }}
                    </div>

                    <div class="dashboard-list-content">

                        <strong>
                            {{ $owner->name }}
                        </strong>

                        <span>
                            {{ $owner->email }}
                        </span>

                    </div>

                    <span class="badge {{ $owner->status === 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($owner->status ?? 'active') }}
                    </span>

                </div>

            @empty

                <div class="dashboard-empty">
                    Belum ada owner.
                </div>

            @endforelse

        </div>

    </div>

    <div class="dashboard-card">

        <div class="dashboard-card-header">
            <h3>Kos Terbaru</h3>
        </div>

        <div class="dashboard-list">

            @forelse ($latestTenants as $tenant)

                <div class="dashboard-list-item">

                    <div class="dashboard-avatar purple">
                        {{ strtoupper(substr($tenant->name ?? 'K', 0, 1)) }}
                    </div>

                    <div class="dashboard-list-content">

                        <strong>
                            {{ $tenant->name }}
                        </strong>

                        <span>
                            {{ $tenant->subdomain }}.jagacost.test
                        </span>

                    </div>

                    <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($tenant->status) }}
                    </span>

                </div>

            @empty

                <div class="dashboard-empty">
                    Belum ada kos.
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection