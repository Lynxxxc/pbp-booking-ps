<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode OTP - Save Point PlayStation</title>
</head>
<body style="margin:0;padding:24px;background:#0b2ea6;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border:3px solid #10131a;border-radius:16px;padding:32px;color:#10131a;">
        <p style="margin:0 0 4px;font-size:22px;font-weight:bold;">Save Point PlayStation</p>
        <p style="margin:0 0 20px;font-size:13px;letter-spacing:2px;color:#0b2ea6;font-weight:bold;">VERIFIKASI EMAIL</p>

        <p style="font-size:15px;line-height:1.6;">Halo, {{ $user->name }}.</p>
        <p style="font-size:15px;line-height:1.6;">
            Pakai kode OTP di bawah ini untuk memverifikasi email akun Save Point
            PlayStation kamu. Kode berlaku <strong>10 menit</strong> dan hanya bisa
            dipakai satu kali.
        </p>

        <p style="text-align:center;margin:28px 0;">
            <span style="display:inline-block;background:#ffd21f;color:#10131a;font-weight:bold;font-size:32px;letter-spacing:10px;padding:16px 24px 16px 34px;border:3px solid #10131a;border-radius:16px;">
                {{ $code }}
            </span>
        </p>

        <p style="font-size:13px;line-height:1.6;color:#444;">
            Jangan bagikan kode ini ke siapa pun, termasuk yang mengaku dari
            Save Point PlayStation.
        </p>

        <p style="font-size:13px;line-height:1.6;color:#444;">
            Kalau kamu tidak merasa mendaftar, abaikan saja email ini — akun tidak
            akan aktif tanpa kode tersebut.
        </p>

        <p style="font-size:13px;color:#888;margin-top:24px;">— Tim Save Point PlayStation</p>
    </div>
</body>
</html>
