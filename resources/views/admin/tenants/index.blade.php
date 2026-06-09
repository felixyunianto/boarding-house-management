@extends('layouts.admin')

@section('title', 'Tenant Management')

@section('page_title', 'Tenant / Kos Management')

@section('page_description')
    Kelola seluruh kos yang terdaftar di JagaCost.
@endsection

@section('content')

<div class="table-card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama Kos</th>
                <th>Owner</th>
                <th>Subdomain</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tenants as $tenant)
                <tr>
                    <td>
                        <div class="kost-info">
                            <div class="kost-icon">
                                {{ strtoupper(substr($tenant->name ?? 'K', 0, 1)) }}
                            </div>

                            <div>
                                <strong>
                                    {{ $tenant->name }}
                                </strong>

                                <span>
                                    {{ $tenant->address ?? 'Alamat belum diisi' }}
                                </span>
                            </div>

                        </div>
                    </td>
                    <td>
                        <div class="subdomain-cell">
                            <strong>
                                {{ $tenant->owner->name ?? '-' }}
                            </strong>
                            <span>
                                {{ $tenant->owner->email ?? '-' }}
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="subdomain-cell">
                            <strong>
                                {{ $tenant->subdomain }}
                            </strong>
                            <span>
                                {{ $tenant->subdomain }}.jagacost.test
                            </span>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $tenant->status === 'active' ? 'success' : 'danger' }}">
                            {{ $tenant->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        {{ $tenant->created_at?->format('d M Y') }}
                    </td>
                    <td>
                        <div class="table-actions">
                            <a
                                href="{{ route('admin.tenants.show', $tenant->id) }}"
                                class="open-btn">
                                Detail
                                <i class="mdi mdi-chevron-right"></i>
                            </a>
                            <form
                                method="POST"
                                action="{{ route('admin.tenants.toggle-status', $tenant->id) }}">
                                @csrf
                                @method('PATCH')
                                <x-button
                                    type="submit"
                                    variant="{{$tenant->status === 'active' ? 'danger' : 'success'}}"
                                    size="sm">
                                    {{ $tenant->status === 'active'
                                        ? 'Nonaktifkan'
                                        : 'Aktifkan'
                                    }}
                                </x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="data-table-empty">
                        Belum ada kos terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <x-pagination :paginator="$tenants" />
</div>

@endsection