<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Lapor - Buat Pengaduan Warga</title>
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
            background: linear-gradient(135deg, #f0f4fd 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #2d3748;
        }

        .navbar-brand-custom {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .form-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.07);
            background: #ffffff;
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 2rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .upload-area {
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            padding: 1.5rem;
            text-align: center;
            background-color: #f8fafc;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .upload-area:hover {
            border-color: #3b82f6;
            background-color: #f0f7ff;
        }

        .btn-submit {
            border-radius: 12px;
            padding: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.3);
            transition: all 0.2s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(37, 99, 235, 0.4);
        }

        .ai-badge {
            background: rgba(59, 130, 246, 0.12);
            color: #2563eb;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        #imagePreview {
            max-height: 200px;
            border-radius: 10px;
            display: none;
            object-fit: cover;
            margin-top: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom d-flex align-items-center gap-2" href="{{ Auth::check() && Auth::user()->isAdmin() ? route('admin.pengaduan') : route('lapor.create') }}">
            <span class="badge bg-primary rounded-3 p-2"><i class="bi bi-robot"></i></span>
            <span>Smart<span class="text-primary">Lapor</span></span>
        </a>
        <div class="d-flex align-items-center gap-2 ms-auto">
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.pengaduan') }}" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                    </a>
                @endif
                <div class="d-flex align-items-center gap-2 ms-2">
                    <span class="badge {{ Auth::user()->isAdmin() ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }} px-2 py-1 rounded-2">
                        <i class="bi {{ Auth::user()->isAdmin() ? 'bi-shield-lock' : 'bi-person' }} me-1"></i>{{ Auth::user()->isAdmin() ? 'Admin' : 'Warga' }}
                    </span>
                    <span class="text-white small d-none d-md-inline fw-semibold">
                        {{ Auth::user()->name }}
                    </span>
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger px-3 py-2 rounded-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="/login" class="btn btn-sm btn-primary px-3 py-2 rounded-3 ms-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Warga
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            
            <div class="form-card">
                <!-- Header -->
                <div class="form-header text-center">
                    <div class="ai-badge bg-white bg-opacity-10 text-white mb-2">
                        <i class="bi bi-stars text-warning"></i> Didukung Gemini AI
                    </div>
                    <h3 class="fw-bold mb-1">Formulir Pengaduan Warga</h3>
                    <p class="text-white-50 small mb-0">Laporkan keluhan atau permasalahan lingkungan Anda. AI akan mengklasifikasikan kategori dan urgensinya secara instan.</p>
                </div>

                <!-- Form Body -->
                <div class="p-4 p-md-5">
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-shield-x fs-5"></i>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (isset($errors) && $errors->any())
                        <div class="alert alert-danger rounded-3 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="/lapor" method="POST" enctype="multipart/form-data" id="formLapor">
                        @csrf

                        <!-- Deskripsi Keluhan -->
                        <div class="mb-4">
                            <label for="isi_laporan" class="form-label fw-bold d-flex justify-content-between">
                                <span><i class="bi bi-chat-left-text text-primary me-2"></i>Deskripsikan Keluhan Anda</span>
                                <span class="text-danger small">*Wajib</span>
                            </label>
                            <textarea class="form-control" id="isi_laporan" name="isi_laporan" rows="4" 
                                placeholder="Tuliskan secara jelas, contoh: Ada jalan berlubang cukup besar dan lampu jalan padam di persimpangan jalan utama, sangat membahayakan warga..." required>{{ old('isi_laporan') }}</textarea>
                            <div class="form-text small text-muted mt-1">
                                <i class="bi bi-info-circle me-1"></i> Gemini AI akan membaca kalimat keluhan ini untuk menentukan tingkat urgensi & kategori.
                            </div>
                        </div>

                        <!-- Unggah Foto -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="bi bi-camera text-primary me-2"></i>Unggah Foto Bukti <span class="text-muted fw-normal small">(Opsional)</span>
                            </label>
                            <div class="upload-area" onclick="document.getElementById('foto').click()">
                                <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-1"></i>
                                <span class="fw-semibold text-dark d-block">Pilih file foto atau klik di sini</span>
                                <span class="text-muted small">Mendukung format JPG, JPEG, PNG (Maksimal 2MB)</span>
                                <input class="d-none" type="file" id="foto" name="foto" accept="image/*" onchange="previewFile(event)">
                                <center>
                                    <img id="imagePreview" alt="Pratinjau Foto">
                                </center>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" id="btnSubmit" class="btn btn-primary btn-submit w-100 text-white d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-send-fill"></i>
                            <span>Kirim Laporan & Analisis AI</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer info -->
            <div class="text-center mt-4 text-muted small">
                SmartLapor &bull; Sistem Layanan Pengaduan Masyarakat Otomatis Berbasis Kecerdasan Buatan
            </div>

        </div>
    </div>
</div>

<script>
    // Preview gambar sebelum diupload
    function previewFile(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }

    // Ubah tombol saat dikirim agar ada feedback ke user
    document.getElementById('formLapor').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sedang dianalisis oleh AI... Mohon tunggu...';
    });
</script>

</body>
</html>
