<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Aktivasi Akun JagaKost</title>
</head>
<body style="margin:0;padding:0;background:#F5F7FB;font-family:Arial,sans-serif;color:#111827;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 16px;background:#F5F7FB;">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#FFFFFF;border-radius:18px;padding:32px;border:1px solid #E5E7EB;">
                    <tr>
                        <td>

                            <h2 style="margin:0 0 8px;font-size:24px;color:#111827;">
                                Halo, {{ $user->name }}
                            </h2>

                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#64748B;">
                                Anda telah diundang untuk menggunakan JagaKost sebagai penghuni.
                            </p>

                            <p style="margin:0 0 24px;font-size:15px;line-height:1.7;color:#64748B;">
                                Klik tombol di bawah ini untuk aktivasi akun dan membuat password Anda.
                            </p>

                            <a
                                href="{{ $url }}"
                                style="display:inline-block;background:#4F46E5;color:#FFFFFF;text-decoration:none;padding:14px 22px;border-radius:12px;font-size:15px;font-weight:700;">
                                Aktivasi Akun
                            </a>

                            <p style="margin:28px 0 0;font-size:13px;line-height:1.7;color:#94A3B8;">
                                Link ini hanya berlaku sementara. Jika Anda tidak merasa menerima undangan ini, abaikan email ini.
                            </p>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>