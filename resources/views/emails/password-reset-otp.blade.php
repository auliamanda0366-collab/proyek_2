<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Pemulihan Kata Sandi - TAC Floristry</title>
</head>
<body style="margin:0;padding:24px 16px;background:#fff7f8;font-family:'Segoe UI',Arial,sans-serif;color:#30252a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #f4dce2;border-radius:24px;overflow:hidden;box-shadow:0 8px 24px rgba(152,70,93,0.08);">
        <tr>
            <td style="background:linear-gradient(120deg,#98465D,#d4778a);padding:26px 28px;text-align:center;color:#ffffff;">
                <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;opacity:0.9;">TAC FLORISTRY</p>
                <h1 style="margin:8px 0 0;font-size:22px;font-weight:700;">Pemulihan Kata Sandi {{ $portalLabel }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:28px;">
                <p style="margin:0 0 12px;font-size:15px;line-height:1.6;">
                    Halo <strong>{{ $recipientName }}</strong>,
                </p>
                <p style="margin:0 0 22px;font-size:14px;line-height:1.65;color:#66555a;">
                    Kami menerima permintaan pemulihan kata sandi untuk akun <strong>{{ $portalLabel }} TAC Floristry</strong> Anda. Anda bisa langsung klik tombol di bawah atau masukkan kode verifikasi 6 digit berikut:
                </p>

                @if(!empty($resetUrl))
                    <div style="margin:0 0 22px;text-align:center;">
                        <a href="{{ $resetUrl }}"
                           style="display:inline-block;padding:14px 28px;border-radius:999px;background:#98465D;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">
                            Ubah Kata Sandi Sekarang
                        </a>
                    </div>
                @endif

                <div style="margin:0 0 22px;padding:18px 16px;border-radius:18px;background:#fff1f4;border:1px dashed #d77d91;text-align:center;">
                    <span style="display:block;font-size:11px;font-weight:700;letter-spacing:1.2px;color:#98465D;text-transform:uppercase;margin-bottom:8px;">
                        Kode Verifikasi Gmail
                    </span>
                    <span style="display:inline-block;font-size:32px;font-weight:800;letter-spacing:8px;color:#30252a;">
                        {{ $otpCode }}
                    </span>
                </div>

                @if(!empty($resetUrl))
                    <p style="margin:0 0 12px;font-size:12px;line-height:1.6;color:#78666b;word-break:break-all;">
                        Atau buka tautan berikut di browser: <a href="{{ $resetUrl }}" style="color:#98465D;">{{ $resetUrl }}</a>
                    </p>
                @endif

                <p style="margin:0 0 12px;font-size:13px;line-height:1.6;color:#78666b;">
                    Tautan dan kode ini berlaku selama <strong>{{ $expiresMinutes }} menit</strong>. Demi keamanan akun Anda, jangan bagikan kepada siapa pun.
                </p>
                <p style="margin:0;font-size:12px;line-height:1.6;color:#9b888d;">
                    Jika Anda tidak merasa meminta reset kata sandi, silakan abaikan email ini.
                </p>
            </td>
        </tr>
        <tr>
            <td style="background:#fffafa;border-top:1px solid #f4e4e8;padding:16px 28px;text-align:center;font-size:11px;color:#9b888d;">
                © {{ date('Y') }} TAC Floristry • Bouquet &amp; Gift
            </td>
        </tr>
    </table>
</body>
</html>
