
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Kode Verifikasi Foodora Market</title>

</head>

<body style="margin:0;padding:24px;background:#f4f6fa;font-family:Arial,sans-serif;color:#0b1930;">

    <table width="100%" cellpadding="0" cellspacing="0">

        <tr>

            <td align="center">

                <table width="100%"
                       cellpadding="0"
                       cellspacing="0"
                       style="max-width:560px;background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;">

                    <tr>

                        <td style="background:#0b1930;padding:30px;text-align:center;color:#ffffff;">

                            <h1 style="margin:0;font-size:30px;">
                                Foodora.
                            </h1>

                            <p style="margin:8px 0 0;font-size:11px;letter-spacing:3px;color:#cbd5e1;">
                                FOOD MARKETPLACE
                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td style="padding:35px 25px;text-align:center;">

                            <h2 style="margin:0 0 20px;font-size:24px;">
                                Verifikasi Email Kamu
                            </h2>

                            <p style="font-size:15px;line-height:1.8;color:#475569;">

                                Halo, <strong>{{ $name }}</strong>!

                            </p>

                            <p style="font-size:14px;line-height:1.8;color:#64748b;">

                                Terima kasih telah bergabung
                                dengan Foodora Market.

                                Gunakan kode berikut untuk
                                memverifikasi alamat email kamu.

                            </p>

                            <div style="margin:28px 0;padding:24px 10px;background:#f1f5f9;border:1px dashed #94a3b8;border-radius:14px;">

                                <p style="margin:0 0 12px;font-size:12px;font-weight:bold;color:#64748b;">

                                    KODE VERIFIKASI

                                </p>

                                <div style="font-size:36px;font-weight:bold;letter-spacing:8px;color:#0b1930;">

                                    {{ $otp }}

                                </div>

                            </div>

                            <p style="font-size:14px;color:#475569;line-height:1.8;">

                                Kode ini berlaku selama
                                <strong>5 menit</strong>.

                            </p>

                            <p style="font-size:13px;color:#64748b;line-height:1.8;">

                                Masukkan kode tersebut pada
                                halaman verifikasi Foodora Market.

                                Kamu tidak perlu membuka tautan
                                apa pun dari email ini.

                            </p>

                            <div style="margin-top:25px;padding:16px;background:#fff7ed;border-radius:10px;color:#9a3412;font-size:12px;line-height:1.8;">

                                Demi keamanan akun, jangan berikan
                                kode OTP ini kepada siapa pun,
                                termasuk pihak yang mengaku sebagai
                                administrator Foodora Market.

                            </div>

                            <p style="margin-top:25px;font-size:12px;color:#94a3b8;line-height:1.8;">

                                Jika kamu tidak meminta kode ini,
                                abaikan email tersebut.

                            </p>

                        </td>

                    </tr>

                    <tr>

                        <td style="padding:22px;background:#f8fafc;text-align:center;font-size:12px;color:#94a3b8;">

                            &copy; {{ date('Y') }} Foodora Market.

                            <br>

                            Email ini dikirim secara otomatis.

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>

</html>
