<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - Sistem Informasi Perpustakaan</title>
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
        .auth-card {
            max-width: 450px;
            width: 100%;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            padding: 2.25rem 2rem;
        }
        .otp-input {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: 0.5rem;
            text-align: center;
            height: 52px;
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
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Buat Password Baru</h4>
            <p class="text-muted small mb-0">
                Masukkan kode OTP 6 digit yang dikirim ke:<br>
                <strong class="text-dark">{{ $email }}</strong>
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success small rounded-3 py-2">{{ session('success') }}</div>
        @endif

        <form action="{{ route('password.update.otp') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Kode OTP 6 Digit</label>
                <input type="text" name="otp_code" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                       class="form-control otp-input @error('otp_code') is-invalid @enderror"
                       placeholder="000000" required autofocus>
                @error('otp_code')
                    <div class="invalid-feedback text-center mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-dark">Password Baru</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 6 karakter" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-dark">Ulangi Password Baru</label>
                <input type="password" name="password_confirmation"
                       class="form-control"
                       placeholder="Ketik ulang password baru" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3" style="background-color: #525CEB; border-color: #525CEB;">
                <i class="bi bi-check-circle me-1"></i> Simpan Password Baru
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="small text-muted mb-2">Belum menerima kode OTP di kotak masuk atau folder Spam?</p>
            <form action="{{ route('password.resend.otp') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link btn-sm fw-bold text-decoration-none p-0">
                    <i class="bi bi-arrow-clockwise me-1"></i> Kirim Ulang Kode OTP
                </button>
            </form>
        </div>
    </div>
</body>
</html>