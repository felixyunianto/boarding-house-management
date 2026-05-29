<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        .header {
            margin-bottom: 32px;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6B7280;
        }

        .stats {
            width: 100%;
            margin-bottom: 28px;
        }

        .stats td {
            width: 33.33%;
            padding: 14px;
            border: 1px solid #E5E7EB;
        }

        .stats-label {
            font-size: 11px;
            color: #6B7280;
            margin-bottom: 8px;
        }

        .stats-value {
            font-size: 18px;
            font-weight: bold;
        }

        .section-title {
            margin: 28px 0 14px;
            font-size: 16px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            padding: 12px;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            text-align: left;
        }

        table.data td {
            padding: 12px;
            border: 1px solid #E5E7EB;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 32px;
            font-size: 11px;
            color: #9CA3AF;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="header">

    <div class="title">
        Financial Report
    </div>

    <div class="subtitle">
        Generated at {{ now()->format('d M Y H:i') }}
    </div>

</div>

<table class="stats">

    <tr>

        <td>
            <div class="stats-label">Revenue</div>

            <div class="stats-value">
                Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
            </div>
        </td>

        <td>
            <div class="stats-label">Expenses</div>

            <div class="stats-value">
                Rp {{ number_format($stats['expenses'] ?? 0, 0, ',', '.') }}
            </div>
        </td>

        <td>
            <div class="stats-label">Profit</div>

            <div class="stats-value">
                Rp {{ number_format($stats['profit'] ?? 0, 0, ',', '.') }}
            </div>
        </td>

    </tr>

</table>

<div class="section-title">
    Latest Payments
</div>

<table class="data">

    <thead>
        <tr>
            <th>Invoice</th>
            <th>Room</th>
            <th>Date</th>
            <th class="text-right">Amount</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($payments as $payment)

            <tr>

                <td>
                    {{ $payment->bill->invoice_number ?? '-' }}
                </td>

                <td>
                    {{ $payment->bill->room->name ?? '-' }}
                </td>

                <td>
                    {{ $payment->paid_at?->format('d M Y') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </td>

            </tr>

        @endforeach

    </tbody>

</table>

<div class="section-title">
    Latest Expenses
</div>

<table class="data">

    <thead>
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th class="text-right">Amount</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($expenses as $expense)

            <tr>

                <td>
                    {{ $expense->title }}
                </td>

                <td>
                    {{ $expense->expense_date?->format('d M Y') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($expense->amount, 0, ',', '.') }}
                </td>

            </tr>

        @endforeach

    </tbody>

</table>

<div class="footer">
    © {{ now()->year }} JagaCost Financial Report
</div>

</body>
</html>