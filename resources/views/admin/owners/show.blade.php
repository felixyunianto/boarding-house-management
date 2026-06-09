@extends('layouts.admin')

@section('title', 'Detail Owner')

@section('page_title', 'Detail Owner')

@section('page_description')
    Detail owner dan daftar kos yang dimiliki.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">Owner</span>
        <h2>{{ $owner->name }}</h2>
        <p>{{ $owner->email }}</p>
    </div>

    <span class="badge {{ $owner->status === 'active' ? 'success' : 'danger' }}">
        {{ $owner->status === 'active' ? 'Aktif' : 'Nonaktif' }}
    </span>
</div>

<div class="stat-grid">
    <x-status-card icon="mdi-home-city-outline" label="Total Kos" value="{{ $owner->tenants->count() }}" description="Kos milik owner" />

    <x-status-card icon="mdi-check-circle-outline" label="Kos Aktif" value="{{ $owner->tenants->where('status', 'active')->count() }}" description="Tenant aktif" color="success" />

    <x-status-card icon="mdi-close-circle-outline" label="Kos Nonaktif" value="{{ $owner->tenants->where('status', 'inactive')->count() }}" description="Tenant nonaktif" color="danger" />
</div>

<div class="table-card">
    <div class="dashboard-card-header">
        <h3>Daftar Kos</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Kos</th>
                <th>Subdomain</th>
                <th>Status</th>
                <th>Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($owner->tenants as $tenant)
                <tr>
                    <td>
                        <div class="subdomain-cell">
                            <strong>{{ $tenant->name }}</strong>
                            <span>{{ $tenant->address ?? 'Alamat belum diisi' }}</span>
                        </div>
                    </td>

                    <td>
                        <div class="subdomain-cell">
                            <strong>{{ $tenant->subdomain }}</strong>
                            <span>{{ $tenant->subdomain }}.jagacost.test</span>
                        </div>
                    </td>

                    <td>
                        <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
                            {{ $tenant->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    <td>{{ $tenant->created_at?->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="data-table-empty">
                        Owner belum memiliki kos.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection