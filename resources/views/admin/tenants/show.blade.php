@extends('layouts.admin')

@section('title', 'Detail Kos')

@section('page_title', 'Detail Kos')

@section('page_description')
    Detail tenant / kos yang terdaftar.
@endsection

@section('content')

<div class="bill-detail-card">
    <div>
        <span class="bill-detail-label">
            Nama Kos
        </span>
        <h2>
            {{ $tenant->name }}
        </h2>
        <p>
            {{ $tenant->address ?? 'Alamat belum diisi' }}
        </p>
    </div>
    <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
        {{ $tenant->status === 'active' ? 'Aktif' : 'Nonaktif' }}
    </span>

</div>

<div class="stat-grid">
    <x-status-card
        icon="mdi-account-outline"
        label="Owner"
        value="{{ $tenant->owner->name ?? '-' }}"
        description="{{ $tenant->owner->email ?? '-' }}" />

    <x-status-card
        icon="mdi-web"
        label="Subdomain"
        value="{{ $tenant->subdomain }}"
        description="{{ $tenant->subdomain }}.jagacost.test" />

    <x-status-card
        icon="mdi-database-outline"
        label="Database"
        value="{{ $tenant->database_name }}"
        description="Tenant Database" />
</div>

<div class="table-card">
    <div class="dashboard-card-header">
        <h3>Informasi Tenant</h3>
    </div>
    <table class="data-table">
        <tbody>
            <tr>
                <th>Status</th>
                <td>
                    {{ ucfirst($tenant->status) }}
                </td>
            </tr>
            <tr>
                <th>Dibuat</th>
                <td>
                    {{ $tenant->created_at?->format('d M Y H:i') }}
                </td>
            </tr>
            <tr>
                <th>Updated</th>
                <td>
                    {{ $tenant->updated_at?->format('d M Y H:i') }}
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection