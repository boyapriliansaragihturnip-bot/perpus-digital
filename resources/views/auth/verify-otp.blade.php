<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Sistem Informasi Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0B192C 0%, #1E3E62 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            padding: 1rem;
        }
        .otp-card {
            max-width: 440px;
            width: 100%;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            padding: 2.25rem 2rem;
        }
        .otp-input {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: 0.65rem;
            text-align: center;
            height: 58px;
            border-radius: 0.75rem;
            border: 2px solid #cbd5e1;
        }
        .otp-input:focus {
            border-color: #525CEB;
            box-shadow: 0 0 0 4px rgba(82, 92, 235, 0.15);
        }
    </style>
</head>
<body>
    <div class="otp-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-envelope-check-fill fs-2"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Verifikasi Email Anda</h4>
            <p class="text-muted small mb-0">
                Masukkan 6 digit kode verifikasi yang telah dikirim ke:<br>
                <strong class="text-dark">{{ $email }}</strong>
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success small rounded-3 py-2">{{ session('success') }}</div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning small rounded-3 py-2">{{ session('warning') }}</div>
        @endif

        <form action="{{ route('otp.verify.process') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="otp_code" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                       class="form-control otp-input @error('otp_code') is-invalid @enderror"
                       placeholder="000000" required autofocus>
                @error('otp_code')
                    <div class="invalid-feedback text-center mt-2">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3" style="background-color: #525CEB; border-color: #525CEB;">
                <i class="bi bi-shield-check me-1"></i> Verifikasi &amp; Aktifkan Akun
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="small text-muted mb-2">Belum menerima kode? Periksa folder Spam atau klik:</p>
            <form action="{{ route('otp.resend') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link btn-sm fw-bold text-decoration-none p-0">
                    <i class="bi bi-arrow-clockwise me-1"></i> Kirim Ulang Kode Verifikasi
                </button>
            </form>
        </div>
    </div>
</body>
</html>