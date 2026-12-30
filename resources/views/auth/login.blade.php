<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Lapor - Masuk / Login Warga</title>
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
            max-width: 460px;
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

        .demo-box {
            background-color: #f1f5f9;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 0.85rem;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="p-4 p-sm-5">
        <!-- Logo / Brand -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-4 p-3 shadow-sm mb-3">
                <i class="bi bi-robot fs-2"></i>
            </div>
            <h3 class="fw-bold mb-1">Smart<span class="text-primary">Lapor</span></h3>
            <p class="text-muted small mb-0">Masuk ke akun warga untuk menyampaikan pengaduan lingkungan berbasis AI.</p>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 small d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill fs-6"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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

        <!-- Form Login -->
        <form action="/login" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-dark">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control border-start-0" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label small fw-bold text-dark mb-0">Kata Sandi</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control border-start-0 border-end-0" id="password" name="password" placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword()" style="border-radius: 0 12px 12px 0; border: 1.5px solid #e2e8f0; border-left: none;">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember me -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">
                        Ingat saya di perangkat ini
                    </label>
                </div>
            </div>

            <!-- Tombol Masuk -->
            <button type="submit" class="btn btn-primary btn-auth w-100 text-white mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
            </button>
        </form>

        <!-- Akun Demo Cepat -->
        <div class="demo-box mb-3">
            <div class="small fw-bold text-muted mb-2 text-center"><i class="bi bi-person-badge me-1"></i>Pilih Akun Demo:</div>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 text-start px-3 py-2" onclick="useWargaAccount()">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="bi bi-person me-1"></i>Akun Warga</span>
                        <span class="badge bg-primary-subtle text-primary">Hanya Melapor</span>
                    </div>
                    <div class="text-muted font-monospace" style="font-size: 0.75rem;">warga@example.com / password123</div>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-3 text-start px-3 py-2" onclick="useAdminAccount()">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="bi bi-shield-lock me-1"></i>Akun Admin</span>
                        <span class="badge bg-danger-subtle text-danger">Kelola Dashboard</span>
                    </div>
                    <div class="text-muted font-monospace" style="font-size: 0.75rem;">admin@example.com / admin123</div>
                </button>
            </div>
        </div>

        <!-- Link Registrasi -->
        <div class="text-center small text-muted">
            Belum punya akun warga? 
            <a href="/register" class="fw-bold text-primary text-decoration-none">Daftar di sini</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    function useWargaAccount() {
        document.getElementById('email').value = 'warga@example.com';
        document.getElementById('password').value = 'password123';
    }

    function useAdminAccount() {
        document.getElementById('email').value = 'admin@example.com';
        document.getElementById('password').value = 'admin123';
    }
</script>

</body>
</html>

