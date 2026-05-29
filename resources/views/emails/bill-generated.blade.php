<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tagihan Baru JagaCost</title>
</head>

<body style="
    margin:0;
    padding:40px 20px;
    background:#F5F7FB;
    font-family:Arial, Helvetica, sans-serif;
    color:#111827;
">

    <table
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0">

        <tr>
            <td align="center">

                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                        max-width:640px;
                        background:#FFFFFF;
                        border-radius:24px;
                        overflow:hidden;
                        box-shadow:0 10px 40px rgba(15,23,42,.08);
                    ">

                    <tr>
                        <td style="
                            padding:40px;
                            background:#4F46E5;
                        ">
                            <table
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0">

                                <tr>
                                    <td>

                                        <div style="
                                            width:56px;
                                            height:56px;
                                            border-radius:18px;
                                            background:rgba(255,255,255,.12);
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            margin-bottom:24px;
                                        ">

                                            <img
                                                src="{{ config('app.url') . '/assets/images/logo.png' }}"
                                                alt="JagaCost"
                                                width="36"
                                                height="36"
                                                style="display:block;">

                                        </div>

                                        <h1 style="
                                            margin:0 0 12px;
                                            font-size:32px;
                                            line-height:1.2;
                                            font-weight:800;
                                            color:#FFFFFF;
                                        ">
                                            Tagihan Baru Tersedia
                                        </h1>

                                        <p style="
                                            margin:0;
                                            font-size:15px;
                                            line-height:1.7;
                                            color:rgba(255,255,255,.8);
                                        ">
                                            Halo {{ $user->name }}, tagihan bulanan Anda sudah berhasil dibuat.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:40px;">
                            <table
                                width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                border="0"
                                style="
                                    border:1px solid #E5E7EB;
                                    border-radius:18px;
                                    overflow:hidden;
                                    margin-bottom:32px;
                                ">

                                <tr>
                                    <td style="
                                        padding:20px 24px;
                                        background:#F9FAFB;
                                        border-bottom:1px solid #E5E7EB;
                                    ">

                                        <strong style="
                                            font-size:18px;
                                            color:#111827;
                                        ">
                                            {{ $bill->title }}
                                        </strong>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:24px;">

                                        <table
                                            width="100%"
                                            cellpadding="0"
                                            cellspacing="0"
                                            border="0">

                                            <tr>
                                                <td style="
                                                    padding-bottom:18px;
                                                    color:#6B7280;
                                                    font-size:14px;
                                                ">
                                                    Invoice
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:14px;
                                                        font-weight:700;
                                                        color:#111827;
                                                    ">

                                                    {{ $bill->invoice_number }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="
                                                    padding-bottom:18px;
                                                    color:#6B7280;
                                                    font-size:14px;
                                                ">
                                                    Jatuh Tempo
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        padding-bottom:18px;
                                                        font-size:14px;
                                                        font-weight:700;
                                                        color:#111827;
                                                    ">

                                                    {{ $bill->due_date?->format('d M Y') }}

                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="
                                                    color:#6B7280;
                                                    font-size:14px;
                                                ">
                                                    Total Tagihan
                                                </td>

                                                <td
                                                    align="right"
                                                    style="
                                                        font-size:24px;
                                                        font-weight:800;
                                                        color:#4F46E5;
                                                    ">

                                                    Rp {{ number_format($bill->amount, 0, ',', '.') }}

                                                </td>
                                            </tr>

                                        </table>

                                    </td>
                                </tr>

                            </table>

                            <p style="
                                margin:0 0 28px;
                                font-size:15px;
                                line-height:1.8;
                                color:#4B5563;
                            ">
                                Silakan login ke dashboard JagaCost untuk melihat detail tagihan dan melakukan pembayaran sebelum tanggal jatuh tempo.
                            </p>

                            <a
                                href="{{ url('/') }}"
                                style="
                                    display:inline-block;
                                    padding:14px 24px;
                                    background:#4F46E5;
                                    border-radius:14px;
                                    color:#FFFFFF;
                                    text-decoration:none;
                                    font-size:14px;
                                    font-weight:700;
                                ">

                                Buka Dashboard

                            </a>

                            <p style="
                                margin:0 0 28px;
                                font-size:15px;
                                line-height:1.8;
                                color:#4B5563;
                            ">
                                Abaikan email ini jika sudah melakukan pembayaran.
                            </p>

                        </td>
                    </tr>

                    <tr>
                        <td style="
                            padding:28px 40px;
                            border-top:1px solid #E5E7EB;
                            background:#F9FAFB;
                        ">

                            <p style="
                                margin:0 0 8px;
                                font-size:13px;
                                color:#6B7280;
                            ">
                                Email ini dikirim otomatis oleh sistem JagaCost.
                            </p>

                            <p style="
                                margin:0;
                                font-size:13px;
                                color:#9CA3AF;
                            ">
                                © {{ now()->year }} JagaCost. All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>

</html>