<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:'Segoe UI', Arial, sans-serif; color:#082653;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#f4f5f7; padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:540px; background:#ffffff; border-radius:20px; border:1px solid #e2e8f0; overflow:hidden; box-shadow:0 12px 32px rgba(8,38,83,0.08);">
                    <tr>
                        <td style="background:linear-gradient(135deg, #082653 0%, #142852 100%); padding:26px 28px; text-align:center;">
                            <div style="font-size:11px; font-weight:700; letter-spacing:1.4px; color:#93c5fd; text-transform:uppercase;">PORTAL INTERNAL OWNER</div>
                            <div style="font-size:20px; font-weight:800; color:#ffffff; margin-top:4px;">TOKO LISTRIK <span style="color:#B91C1C;">SINAR SEJAHTERA</span></div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 28px;">
                            <h1 style="margin:0 0 12px; font-size:20px; font-weight:700; color:#082653;">Permintaan Reset Kata Sandi</h1>
                            <p style="margin:0 0 16px; font-size:14px; line-height:1.65; color:#3d4350;">
                                Halo <strong>{{ $namaPengguna }}</strong>,
                            </p>
                            <p style="margin:0 0 22px; font-size:14px; line-height:1.65; color:#3d4350;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun Portal Owner Anda. Klik tombol di bawah ini untuk membuat kata sandi baru:
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:0 0 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" style="display:inline-block; padding:14px 28px; border-radius:12px; background-color:#082653; color:#ffffff; font-size:14px; font-weight:700; text-decoration:none;">
                                            Atur Ulang Kata Sandi
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <div style="padding:14px 16px; border-radius:12px; background:#eff5ff; border:1px solid #dbeafe; font-size:13px; line-height:1.6; color:#1e40af; margin-bottom:20px;">
                                <strong>Penting:</strong> Tautan ini hanya berlaku selama <strong>{{ $expireMinutes }} menit</strong> dan hanya dapat digunakan <strong>satu kali</strong>.
                            </div>
                            <p style="margin:0 0 8px; font-size:12.5px; line-height:1.6; color:#5b616e;">
                                Jika Anda tidak pernah meminta reset kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.
                            </p>
                            <p style="margin:14px 0 0; font-size:11.5px; line-height:1.5; color:#64748b; word-break:break-all;">
                                Jika tombol tidak berfungsi, salin dan buka tautan berikut di browser:<br>
                                <a href="{{ $resetUrl }}" style="color:#082653;">{{ $resetUrl }}</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px; background:#f8fafc; border-top:1px solid #e2e8f0; text-align:center; font-size:12px; color:#64748b;">
                            &copy; {{ date('Y') }} Toko Listrik Sinar Sejahtera Parepare.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
