<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 32px;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #111827;
            background: #FFFFFF;
        }

        .invoice {
            border: 1px solid #E5E7EB;
            border-radius: 18px;
            overflow: hidden;
        }

        .header {
            padding: 32px;
            background: #4F46E5;
            color: #FFFFFF;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 28px;
        }

        .header-table {
            width: 100%;
        }

        .header-title {
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header-meta {
            text-align: right;
            font-size: 12px;
            line-height: 1.8;
            color: #E0E7FF;
        }

        .content {
            padding: 32px;
        }

        .summary {
            width: 100%;
            margin-bottom: 28px;
        }

        .summary-card {
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            padding: 18px;
        }

        .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #6B7280;
            margin-bottom: 8px;
        }

        .value {
            font-size: 15px;
            font-weight: bold;
            color: #111827;
        }

        .muted {
            margin-top: 6px;
            font-size: 12px;
            color: #6B7280;
        }

        .section-title {
            margin: 28px 0 14px;
            font-size: 15px;
            font-weight: bold;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            overflow: hidden;
        }

        .items th {
            padding: 14px;
            background: #F9FAFB;
            color: #6B7280;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            text-align: left;
            border-bottom: 1px solid #E5E7EB;
        }

        .items td {
            padding: 16px 14px;
            border-bottom: 1px solid #F3F4F6;
            vertical-align: top;
        }

        .items tr:last-child td {
            border-bottom: none;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            background: #FEF3C7;
            color: #92400E;
        }

        .badge.paid {
            background: #DCFCE7;
            color: #166534;
        }

        .badge.overdue {
            background: #FEE2E2;
            color: #991B1B;
        }

        .total-box {
            width: 300px;
            margin-left: auto;
            margin-top: 28px;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            overflow: hidden;
        }

        .total-row {
            padding: 14px 18px;
            border-bottom: 1px solid #E5E7EB;
        }

        .total-row:last-child {
            border-bottom: none;
            background: #F9FAFB;
        }

        .total-table {
            width: 100%;
        }

        .total-label {
            color: #6B7280;
        }

        .total-value {
            text-align: right;
            font-weight: bold;
        }

        .grand-total {
            font-size: 22px;
            color: #4F46E5;
        }

        .note {
            margin-top: 32px;
            padding: 18px;
            border-radius: 14px;
            background: #F9FAFB;
            color: #4B5563;
            line-height: 1.7;
        }

        .footer {
            padding: 22px 32px;
            border-top: 1px solid #E5E7EB;
            color: #9CA3AF;
            font-size: 11px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="invoice">

    <div class="header">
        <div class="brand">JagaCost</div>

        <table class="header-table">
            <tr>
                <td>
                    <div class="header-title">INVOICE</div>
                </td>

                <td class="header-meta">
                    <strong>{{ $bill->invoice_number }}</strong><br>
                    Dibuat: {{ $bill->created_at?->format('d M Y') }}<br>
                    Jatuh Tempo: {{ $bill->due_date?->format('d M Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="content">

        <table class="summary">
            <tr>
                <td width="50%" style="padding-right: 10px;">
                    <div class="summary-card">
                        <div class="label">Ditagihkan Kepada</div>
                        <div class="value">{{ auth()->user()->name ?? 'Penghuni' }}</div>
                        <div class="muted">{{ auth()->user()->email ?? '-' }}</div>
                    </div>
                </td>

                <td width="50%" style="padding-left: 10px;">
                    <div class="summary-card">
                        <div class="label">Detail Kamar</div>
                        <div class="value">Kamar {{ $bill->room->name ?? '-' }}</div>
                        <div class="muted">{{ $bill->room->description ?? '-' }}</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-title">Detail Tagihan</div>

        <table class="items">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>
                        <strong>{{ $bill->title }}</strong><br>
                        <span style="color:#6B7280;">
                            {{ $bill->description ?? 'Tagihan sewa kamar.' }}
                        </span>
                    </td>

                    <td>
                        {{ $bill->period_start?->format('d M Y') }}<br>
                        <span style="color:#6B7280;">
                            s/d {{ $bill->period_end?->format('d M Y') }}
                        </span>
                    </td>

                    <td>
                        <span class="badge {{ $bill->status === 'paid' ? 'paid' : ($bill->status === 'overdue' ? 'overdue' : '') }}">
                            {{ strtoupper($bill->status) }}
                        </span>
                    </td>

                    <td class="text-right">
                        <strong>Rp {{ number_format($bill->amount, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            <div class="total-row">
                <table class="total-table">
                    <tr>
                        <td class="total-label">Subtotal</td>
                        <td class="total-value">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <div class="total-row">
                <table class="total-table">
                    <tr>
                        <td class="total-label">Total</td>
                        <td class="total-value grand-total">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="note">
            Silakan lakukan pembayaran sebelum tanggal jatuh tempo. Invoice ini dibuat otomatis oleh sistem JagaCost.
        </div>

    </div>

    <div class="footer">
        © {{ now()->year }} JagaCost. Invoice ini sah dan dihasilkan secara otomatis oleh sistem.
    </div>

</div>

</body>
</html>