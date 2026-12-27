<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password Staf</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8fafc; padding: 24px; color: #1e293b;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 28px; border: 1px solid #e2e8f0;">
        <h2 style="margin-top: 0; color: #0f172a;">Reset Password Akun Staf</h2>
        <p style="font-size: 14px; line-height: 1.6;">
            Halo <strong>{{ $staf->nama_lengkap }}</strong>,
        </p>
        <p style="font-size: 14px; line-height: 1.6;">
            Kami menerima permintaan untuk mengatur ulang password akun portal staf Bayde Music Course Anda. Klik tombol di bawah ini untuk membuat password baru:
        </p>
        <p style="text-align: center; margin: 28px 0;">
            <a href="{{ $resetUrl }}"
               style="background-color: #EC6907; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: bold; font-size: 14px; display: inline-block;">
                Reset Password Sekarang
            </a>
        </p>
        <p style="font-size: 12px; color: #64748b; line-height: 1.6;">
            Tautan ini hanya berlaku selama <strong>60 menit</strong>. Jika Anda tidak merasa meminta reset password, abaikan email ini.
        </p>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
        <p style="font-size: 11px; color: #94a3b8; word-break: break-all;">
            Jika tombol tidak berfungsi, salin dan tempel tautan berikut ke browser Anda:<br>
            {{ $resetUrl }}
        </p>
    </div>
</body>
</html>