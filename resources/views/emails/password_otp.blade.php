<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kode OTP BaliHabit</title>
</head>
{{-- Lupa Sandi email (D-61). Email apps ignore our CSS file, so the styles are inline. --}}
<body style="margin:0; padding:24px; background:#F8F7F4; font-family:Arial, Helvetica, sans-serif; color:#1F2937;">
  <div style="max-width:480px; margin:0 auto; background:#FFFFFF; border:1px solid #E5E7EB; border-radius:16px; padding:32px;">
    <p style="margin:0 0 20px; font-size:20px; font-weight:bold;">Bali<span style="color:#10B981;">Habit</span></p>
    <p style="margin:0 0 12px; font-size:15px;">Halo {{ $name }},</p>
    <p style="margin:0 0 20px; font-size:15px; line-height:1.5;">Gunakan kode OTP di bawah ini untuk mengatur ulang kata sandi akun BaliHabit Anda:</p>
    <p style="margin:0 0 20px; padding:16px; background:#ECFDF5; border-radius:12px; text-align:center; font-size:32px; font-weight:bold; letter-spacing:8px; color:#059669;">{{ $code }}</p>
    <p style="margin:0 0 12px; font-size:14px; line-height:1.5;">Kode berlaku selama {{ $minutes }} menit dan hanya bisa dipakai sekali. Jangan bagikan kode ini kepada siapa pun, termasuk tim BaliHabit.</p>
    <p style="margin:0; font-size:13px; line-height:1.5; color:#64748B;">Jika Anda tidak meminta kode ini, abaikan email ini. Kata sandi Anda tidak berubah.</p>
  </div>
</body>
</html>
