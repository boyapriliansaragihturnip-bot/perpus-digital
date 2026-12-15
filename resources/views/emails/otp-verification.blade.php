<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Akun</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7fa; padding: 24px; color: #0B192C;">
    <div style="max-width: 500px; margin: 0 auto; background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 32px;">
        <h2 style="margin-top: 0; color: #0B192C;">Verifikasi Alamat Email</h2>
        <p style="font-size: 15px; line-height: 1.6;">Halo <strong>{{ $nama }}</strong>,</p>
        <p style="font-size: 14px; color: #475569; line-height: 1.6;">
            Terima kasih telah mendaftar sebagai anggota di <strong>Sistem Informasi Perpustakaan</strong>. Masukkan 6 digit kode verifikasi berikut untuk mengaktifkan akun Anda:
        </p>

        <div style="margin: 24px 0; text-align: center; background: #eff6ff; border: 1.5px dashed #525CEB; border-radius: 12px; padding: 18px;">
            <span style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #1e3a8a;">
                {{ $otp }}
            </span>
        </div>

        <p style="font-size: 13px; color: #64748b; line-height: 1.5;">
            Kode ini berlaku selama <strong>10 menit</strong>. Jangan bagikan kode ini kepada siapa pun.
        </p>
    </div>
</body>
</html>