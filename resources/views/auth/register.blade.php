<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Lapor - Pendaftaran Akun Warga</title>
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            border: none;
            border-radius: 22px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            background: #ffffff;
            overflow: hidden;
            max-width: 480px;
            width: 100%;
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .input-group-text {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            color: #64748b;
        }

        .btn-auth {
            border-radius: 12px;
            padding: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
            transition: all 0.2s ease;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="p-4 p-sm-5">
        <!-- Logo / Brand -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-4 p-3 shadow-sm mb-3">
                <i class="bi bi-person-plus-fill fs-2"></i>
            </div>
            <h3 class="fw-bold mb-1">Daftar Akun Warga</h3>
            <p class="text-muted small mb-0">Buat akun untuk menyampaikan pengaduan & memantau status tindak lanjut.</p>
        </div>

        <!-- Error Alert -->
        @if (isset($errors) && $errors->any())
            <div class="alert alert-danger rounded-3 border-0 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Register -->
        <form action="/register" method="POST">
            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label for="name" class="form-label small fw-bold text-dark">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control border-start-0" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzi" required autofocus>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-dark">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control border-start-0" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label small fw-bold text-dark">Kata Sandi (Minimal 6 Karakter)</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control border-start-0" id="password" name="password" placeholder="Buat password baru" required>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label small fw-bold text-dark">Ulangi Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-shield-check"></i></span>
                    <input type="password" class="form-control border-start-0" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password di atas" required>
                </div>
            </div>

            <!-- Tombol Daftar -->
            <button type="submit" class="btn btn-primary btn-auth w-100 text-white mb-3">
                <i class="bi bi-check-circle-fill me-1"></i> Buat Akun & Masuk
            </button>
        </form>

        <!-- Link Login -->
        <div class="text-center small text-muted">
            Sudah memiliki akun warga? 
            <a href="/login" class="fw-bold text-primary text-decoration-none">Masuk di sini</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

