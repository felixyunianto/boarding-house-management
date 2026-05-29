@extends('layouts.tenant')

@section('title', 'Tagihan Saya')

@section('page_title', 'Tagihan Saya')

@section('page_description')
Lihat dan bayar tagihan kos Anda.
@endsection

@section('content')

<div class="stat-grid">
    <x-status-card icon="mdi-receipt-text-outline" label="Total Tagihan" value="{{ $stats['total'] ?? 0 }}" description="Semua tagihan" />
    <x-status-card icon="mdi-clock-outline" label="Belum Dibayar" value="{{ $stats['unpaid'] ?? 0 }}" description="Menunggu pembayaran" color="warning" />
    <x-status-card icon="mdi-check-circle-outline" label="Sudah Dibayar" value="{{ $stats['paid'] ?? 0 }}" description="Tagihan lunas" color="success" />
    <x-status-card icon="mdi-alert-circle-outline" label="Terlambat" value="{{ $stats['overdue'] ?? 0 }}" description="Lewat jatuh tempo" color="danger" />
</div>

<div class="table-card">

    <form
        method="GET"
        action="{{ route('tenant.bills.index', ['tenant' => request()->route('tenant')]) }}"
        class="table-toolbar">

        <div class="toolbar-left">
            <div class="select-wrapper">
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="unpaid" @selected(request('status')==='unpaid' )>Belum Dibayar</option>
                    <option value="paid" @selected(request('status')==='paid' )>Lunas</option>
                    <option value="overdue" @selected(request('status')==='overdue' )>Terlambat</option>
                    <option value="cancelled" @selected(request('status')==='cancelled' )>Dibatalkan</option>
                </select>

                <i class="mdi mdi-chevron-down"></i>
            </div>
        </div>

        <div class="toolbar-right">
            <div class="search-box">
                <i class="mdi mdi-magnify"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Cari tagihan..."
                    value="{{ request('search') }}">
            </div>

            <x-button type="submit" variant="outline-primary" icon="mdi-filter-outline">
                Filter
            </x-button>
        </div>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Periode</th>
                <th>Tagihan</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bills as $bill)
            <tr>
                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $bill->period_start?->translatedFormat('F Y') }}</strong>
                        <span>
                            {{ $bill->period_start?->format('d M Y') }}
                            -
                            {{ $bill->period_end?->format('d M Y') }}
                        </span>
                    </div>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>{{ $bill->title }}</strong>
                        <span>Kamar {{ $bill->room->name ?? '-' }}</span>
                    </div>
                </td>

                <td>
                    {{ $bill->due_date?->format('d M Y') }}
                </td>

                <td>
                    <span class="badge {{
                            $bill->status === 'paid'
                                ? 'success'
                                : (
                                    $bill->status === 'overdue'
                                        ? 'danger'
                                        : (
                                            $bill->status === 'cancelled'
                                                ? 'danger'
                                                : 'warning'
                                        )
                                )
                        }}">
                        {{
                                $bill->status === 'paid'
                                    ? 'Lunas'
                                    : (
                                        $bill->status === 'overdue'
                                            ? 'Terlambat'
                                            : (
                                                $bill->status === 'cancelled'
                                                    ? 'Dibatalkan'
                                                    : 'Belum Dibayar'
                                            )
                                    )
                            }}
                    </span>
                </td>

                <td>
                    <div class="subdomain-cell">
                        <strong>Rp {{ number_format($bill->amount, 0, ',', '.') }}</strong>
                        <span>{{ $bill->status === 'paid' ? 'Dibayar' : 'Belum dibayar' }}</span>
                    </div>
                </td>

                <td>
                    <a
                        href="{{ route('tenant.bills.show', [
                                'tenant' => request()->route('tenant'),
                                'bill' => $bill->id
                            ]) }}"
                        class="open-btn">

                        {{ in_array($bill->status, ['unpaid', 'overdue']) ? 'Bayar Sekarang' : 'Lihat Detail' }}
                        <i class="mdi mdi-chevron-right"></i>

                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="data-table-empty">
                    Belum ada tagihan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <x-pagination :paginator="$bills" />

</div>

@endsection