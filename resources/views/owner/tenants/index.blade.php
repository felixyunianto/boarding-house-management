@extends('layouts.owner')

@section('title', 'Kost Saya')

@section('page_title', 'Kost Saya')

@section('page_description')
Kelola semua kost/apart yang Anda miliki.
@endsection

@section('content')
<div class="stat-grid">
    <x-status-card
        icon="mdi-office-building"
        label="Total Kost"
        value="5 (hardcode)"
        description="Semua kost/apart Anda" />

    <x-status-card
        icon="mdi-bed"
        label="Total Kamar"
        value="87 (hardcode)"
        description="Semua kamar terdaftar"
        color="success" />

    <x-status-card
        icon="mdi-check-circle-outline"
        label="Kost Aktif"
        value="4 (hardcode)"
        description="Sedang berjalan"
        color="warning" />
<!-- 
    <x-status-card
        icon="mdi-crown-outline"
        label="Premium Plan"
        value="3"
        description="Kost premium"
        color="primary" /> -->
</div>

<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="mdi mdi-magnify"></i>
            <input
                type="text"
                placeholder="Cari nama kost atau subdomain...">

        </div>
        <div class="toolbar-actions">
            <div class="select-wrapper">
                <select>
                    <option>Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
                <i class="mdi mdi-chevron-down"></i>
            </div>
            <!-- <select>
                <option>Semua Paket</option>
                <option>Free</option>
                <option>Premium</option>
            </select> -->
            <x-button class="primary-action" onclick="openModal('tenantModal')">
                <i class="mdi mdi-plus"></i>
                Tambah Kost
            </x-button>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Kost</th>
                <th>Subdomain</th>
                <!-- <th>Paket</th> -->
                <th>Total Kamar</th>
                <th>Penghuni</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tenants as $tenant)
            <tr>
                <td>
                    <div class="kost-info">
                        <div class="kost-icon">
                            <i class="mdi mdi-office-building"></i>
                        </div>
                        <div>
                            <strong>
                                {{ $tenant->name }}
                            </strong>
                            <span>
                                {{ $tenant->address ?? '-' }}
                            </span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="subdomain-cell">
                        <strong>
                            {{ $tenant->subdomain }}
                        </strong>
                        <a href="{{ $tenant->owner_dashboard_url }}" target="_blank">
                            Buka Dashboard
                        </a>
                    </div>
                </td>
                <!-- <td>
                        <span class="badge primary">
                            {{ $tenant->plan ?? 'Free' }}
                        </span>

                    </td> -->
                <td>
                    {{ $tenant->rooms_count ?? 0 }}
                </td>
                <td>
                    {{ $tenant->users_count ?? 0 }}
                </td>
                <td>
                    <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
                        {{ $tenant->status === 'active'
                                ? 'Aktif'
                                : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <a href="{{ $tenant->owner_dashboard_url }}" target="_blank" class="open-btn">
                        Buka
                        <i class="mdi mdi-open-in-new"></i>
                    </a>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="6" class="data-table-empty">
                        Belum ada data kamar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<x-modal
    id="tenantModal"
    title="Tambah Kost"
    size="sm"
    secondaryText="Cancel"
    secondaryOnclick="closeModal('tenantModal')"
    primaryText="Save"
    primaryOnclick="submitTenantForm()">

    <form
        id="tenantForm"
        method="POST"
        action="{{ route('owner.tenants.store') }}">

        @csrf

        <div class="form-group">
            <label for="tenant_name">Nama Kost</label>

            <div class="input-wrapper @error('tenant_name') input-error @enderror">
                <i class="mdi mdi-office-building"></i>

                <input
                    type="text"
                    id="tenant_name"
                    name="tenant_name"
                    placeholder="Contoh: Kost Melati"
                    value="{{ old('tenant_name') }}">
            </div>

            @error('tenant_name')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">Alamat Kost</label>

            <div class="input-wrapper @error('address') input-error @enderror">
                <i class="mdi mdi-map-marker-outline"></i>

                <input
                    type="text"
                    id="address"
                    name="address"
                    placeholder="Contoh: Jl. Melati No. 10"
                    value="{{ old('address') }}">
            </div>

            @error('address')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

    </form>

</x-modal>

<script>
    function submitTenantForm() {
        document.getElementById('tenantForm').submit();
    }
</script>

@if (
    $errors->has('tenant_name') ||
    $errors->has('address') ||
    session()->has('error')
)
    <script>
        window.addEventListener('load', () => {
            openModal('tenantModal');
        });
    </script>
@endif
@endsection