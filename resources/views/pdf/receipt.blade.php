<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        @page { margin: 32px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #111827;
        }

        .receipt {
            border: 1px solid #E5E7EB;
            border-radius: 18px;
            overflow: hidden;
        }

        .header {
            padding: 32px;
            background: #16A34A;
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
            color: #DCFCE7;
        }

        .content {
            padding: 32px;
        }

        .success-box {
            padding: 18px;
            margin-bottom: 28px;
            border-radius: 14px;
            background: #DCFCE7;
            color: #166534;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            overflow: hidden;
        }

        .info-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #F3F4F6;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .label {
            width: 190px;
            color: #6B7280;
        }

        .value {
            font-weight: bold;
        }

        .amount-box {
            margin-top: 28px;
            padding: 24px;
            border-radius: 16px;
            background: #F9FAFB;
            text-align: right;
        }

        .amount-label {
            color: #6B7280;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .amount {
            font-size: 30px;
            font-weight: bold;
            color: #16A34A;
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

<div class="receipt">

    <div class="header">
        <div class="brand">JagaCost</div>

        <table class="header-table">
            <tr>
                <td>
                    <div class="header-title">RECEIPT</div>
                </td>

                <td class="header-meta">
                    <strong>{{ $payment->external_id }}</strong><br>
                    Dibayar: {{ $payment->paid_at?->format('d M Y H:i') }}<br>
                    Invoice: {{ $payment->bill->invoice_number ?? '-' }}
                </td>
            </tr>
        </table>
    </div>

    <div class="content">

        <div class="success-box">
            Pembayaran berhasil diterima.
        </div>

        <table class="info-table">
            <tr>
                <td class="label">Nama Penghuni</td>
                <td class="value">{{ auth()->user()->name ?? 'Penghuni' }}</td>
            </tr>

            <tr>
                <td class="label">Email</td>
                <td class="value">{{ auth()->user()->email ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Invoice</td>
                <td class="value">{{ $payment->bill->invoice_number ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Tagihan</td>
                <td class="value">{{ $payment->bill->title ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Kamar</td>
                <td class="value">{{ $payment->bill->room->name ?? '-' }}</td>
            </tr>

            <tr>
                <td class="label">Metode Pembayaran</td>
                <td class="value">{{ strtoupper($payment->payment_method ?? '-') }}</td>
            </tr>

            <tr>
                <td class="label">Gateway</td>
                <td class="value">{{ strtoupper($payment->gateway ?? '-') }}</td>
            </tr>

            <tr>
                <td class="label">Status</td>
                <td class="value">{{ strtoupper($payment->status) }}</td>
            </tr>
        </table>

        <div class="amount-box">
            <div class="amount-label">Total Dibayar</div>
            <div class="amount">
                Rp {{ number_format($payment->amount, 0, ',', '.') }}
            </div>
        </div>

    </div>

    <div class="footer">
        © {{ now()->year }} JagaCost. Receipt ini dihasilkan otomatis oleh sistem.
    </div>

</div>

</body>
</html>