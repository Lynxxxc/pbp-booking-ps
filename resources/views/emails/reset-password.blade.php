<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Reset Password - Save Point PlayStation</title>
</head>
<body style="margin:0;padding:24px;background:#0b2ea6;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border:3px solid #10131a;border-radius:16px;padding:32px;color:#10131a;">
        <p style="margin:0 0 4px;font-size:22px;font-weight:bold;">Save Point PlayStation</p>
        <p style="margin:0 0 20px;font-size:13px;letter-spacing:2px;color:#0b2ea6;font-weight:bold;">RESET PASSWORD</p>

        <p style="font-size:15px;line-height:1.6;">Halo, {{ $user->name }}.</p>
        <p style="font-size:15px;line-height:1.6;">
            Kami menerima permintaan untuk mengubah password akun Save Point PlayStation kamu.
            Klik tombol di bawah ini untuk membuat password baru. Link ini hanya berlaku
            <strong>60 menit</strong>.
        </p>

        <p style="text-align:center;margin:28px 0;">
            <a href="{{ $url }}"
               style="display:inline-block;background:#ff4b2e;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:14px 28px;border:3px solid #10131a;border-radius:999px;">
                Buat Password Baru
            </a>
        </p>

        <p style="font-size:13px;line-height:1.6;color:#444;">
            Kalau tombol tidak bisa diklik, salin alamat ini ke browser:<br>
            <a href="{{ $url }}" style="color:#0b2ea6;word-break:break-all;">{{ $url }}</a>
        </p>

        <p style="font-size:13px;line-height:1.6;color:#444;">
            Kalau kamu tidak merasa meminta reset password, abaikan saja email ini —
            password kamu tidak akan berubah.
        </p>

        <p style="font-size:13px;color:#888;margin-top:24px;">— Tim Save Point PlayStation</p>
    </div>
</body>
</html>
