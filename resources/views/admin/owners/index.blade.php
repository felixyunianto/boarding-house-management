@extends('layouts.admin')

@section('title', 'Owner Management')

@section('page_title', 'Owner Management')

@section('page_description')
    Kelola akun owner JagaCost.
@endsection

@section('content')

<div class="table-card">

    <table class="data-table">
        <thead>
            <tr>
                <th>Owner</th>
                <th>Email</th>
                <th>Status</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($owners as $owner)
                <tr>
                    <td>
                        <div class="kost-info">
                            <div class="kost-icon">
                                {{ strtoupper(substr($owner->name ?? 'O', 0, 1)) }}
                            </div>

                            <div>
                                <strong>{{ $owner->name }}</strong>
                                <span>{{ $owner->role }}</span>
                            </div>
                        </div>
                    </td>

                    <td>{{ $owner->email }}</td>

                    <td>
                        <span class="badge {{ $owner->status === 'active' ? 'success' : 'danger' }}">
                            {{ $owner->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    <td>{{ $owner->created_at?->format('d M Y') }}</td>

                    <td>
                        <div class="table-actions">
                            <a
                                href="{{ route('admin.owners.show', $owner->id) }}"
                                class="open-btn">

                                Detail
                                <i class="mdi mdi-chevron-right"></i>
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.owners.toggle-status', $owner->id) }}">

                                @csrf
                                @method('PATCH')

                                <x-button
                                    type="submit"
                                    variant="{{ $owner->status === 'inactive' ? 'success' : 'danger' }}"
                                    size="sm">

                                    {{ $owner->status === 'active'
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
                    <td colspan="5" class="data-table-empty">
                        Belum ada owner.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$owners" />

</div>

@endsection