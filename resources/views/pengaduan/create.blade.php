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

        .history-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
            background: #ffffff;
            overflow: hidden;
        }

        .history-table > :not(caption) > * > * {
            padding: 0.95rem 1.05rem;
            vertical-align: middle;
        }

        .history-table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .badge-custom {
            font-weight: 600;
            padding: 0.42rem 0.72rem;
            border-radius: 8px;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .photo-thumb {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.15s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .photo-thumb:hover {
            transform: scale(1.08);
        }

        .photo-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: #f1f5f9;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .mini-stat {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background-color: #f8fafc;
            padding: 0.75rem 1rem;
        }

        .filter-pill {
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.38rem 0.9rem;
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

            <!-- Bagian Riwayat & Status Pengaduan (Read-Only) -->
        </div>
    </div>

    <div class="row justify-content-center mt-5" id="riwayat">
        <div class="col-xl-11">
            <div class="history-card">
                <div class="p-4 border-bottom bg-white">
                    <div class="row align-items-center g-3 mb-3">
                        <div class="col-md-7">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary-subtle text-primary rounded-2 p-2">
                                    <i class="bi bi-clock-history fs-6"></i>
                                </span>
                                <h4 class="fw-bold mb-0">Riwayat & Status Pengaduan</h4>
                            </div>
                            <p class="text-muted small mb-0">
                                Pantau hasil klasifikasi AI dan tindak lanjut terbaru dari petugas admin (tampilan hanya-baca).
                            </p>
                        </div>
                        <div class="col-md-5 text-md-end">
                            <a href="{{ route('lapor.create', array_filter(['status' => $status_filter])) }}#riwayat" class="btn btn-outline-secondary btn-sm rounded-3">
                                <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang Status
                            </a>
                        </div>
                    </div>

                    <!-- Ringkasan Status -->
                    <div class="row g-2 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="mini-stat d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">Total</div>
                                    <div class="fs-5 fw-bold text-dark">{{ $status_counts['semua'] }}</div>
                                </div>
                                <i class="bi bi-inbox-fill fs-4 text-secondary"></i>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="mini-stat d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">Menunggu</div>
                                    <div class="fs-5 fw-bold text-warning">{{ $status_counts['menunggu'] }}</div>
                                </div>
                                <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="mini-stat d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">Diproses</div>
                                    <div class="fs-5 fw-bold text-primary">{{ $status_counts['diproses'] }}</div>
                                </div>
                                <i class="bi bi-gear-wide-connected fs-4 text-primary"></i>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="mini-stat d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-muted small fw-semibold">Selesai</div>
                                    <div class="fs-5 fw-bold text-success">{{ $status_counts['selesai'] }}</div>
                                </div>
                                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Status & Pencarian -->
                    <div class="row g-2 align-items-center">
                        <div class="col-lg-7">
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('lapor.create') }}#riwayat"
                                   class="btn filter-pill {{ $status_filter === null ? 'btn-dark' : 'btn-outline-secondary' }}">
                                    Semua ({{ $status_counts['semua'] }})
                                </a>
                                <a href="{{ route('lapor.create', ['status' => 'diproses']) }}#riwayat"
                                   class="btn filter-pill {{ $status_filter === 'diproses' ? 'btn-primary' : 'btn-outline-primary' }}">
                                    <i class="bi bi-gear-wide-connected me-1"></i>Diproses ({{ $status_counts['diproses'] }})
                                </a>
                                <a href="{{ route('lapor.create', ['status' => 'selesai']) }}#riwayat"
                                   class="btn filter-pill {{ $status_filter === 'selesai' ? 'btn-success' : 'btn-outline-success' }}">
                                    <i class="bi bi-check-all me-1"></i>Selesai ({{ $status_counts['selesai'] }})
                                </a>
                                <a href="{{ route('lapor.create', ['status' => 'menunggu']) }}#riwayat"
                                   class="btn filter-pill {{ $status_filter === 'menunggu' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
                                    <i class="bi bi-clock-history me-1"></i>Menunggu ({{ $status_counts['menunggu'] }})
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" id="riwayatSearchInput" class="form-control border-start-0" placeholder="Cari keluhan, kategori, atau status...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Riwayat Read-Only -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 history-table" id="tableRiwayat">
                        <thead>
                            <tr>
                                <th style="width: 135px;">Tanggal</th>
                                <th>Isi Laporan</th>
                                <th style="width: 78px;">Foto</th>
                                <th style="width: 165px;">Kategori AI</th>
                                <th style="width: 140px;">Urgensi AI</th>
                                <th style="width: 145px;">Status</th>
                                <th class="text-center" style="width: 130px;">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat_pengaduan as $pengaduan)
                                @php
                                    $fotoSrc = null;
                                    if ($pengaduan->foto) {
                                        $fotoSrc = str_starts_with($pengaduan->foto, 'data:image/') || str_starts_with($pengaduan->foto, 'http://') || str_starts_with($pengaduan->foto, 'https://')
                                            ? $pengaduan->foto
                                            : '/uploads/'.$pengaduan->foto;
                                    }
                                    $kat = $pengaduan->kategori_ai ?? 'Tidak Diketahui';
                                    $urg = $pengaduan->urgensi_ai ?? 'Tidak Diketahui';
                                    $statusLabel = match ($pengaduan->status) {
                                        'diproses' => 'Diproses',
                                        'selesai' => 'Selesai',
                                        default => 'Menunggu',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark small">{{ $pengaduan->created_at?->format('d M Y') }}</div>
                                        <div class="text-muted" style="font-size: 0.76rem;">{{ $pengaduan->created_at?->format('H:i') }} WIB</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark small">{{ \Illuminate\Support\Str::limit($pengaduan->isi_laporan, 90) }}</div>
                                    </td>
                                    <td>
                                        @if ($fotoSrc)
                                            <img src="{{ $fotoSrc }}"
                                                 alt="Bukti Foto"
                                                 class="photo-thumb"
                                                 data-tanggal="{{ $pengaduan->created_at?->format('d M Y H:i') }} WIB"
                                                 data-laporan="{{ $pengaduan->isi_laporan }}"
                                                 data-kategori="{{ $kat }}"
                                                 data-urgensi="{{ $urg }}"
                                                 data-status="{{ $statusLabel }}"
                                                 data-status-key="{{ $pengaduan->status }}"
                                                 data-foto="{{ $fotoSrc }}"
                                                 onclick="showDetailModal(this)"
                                                 title="Klik untuk lihat detail">
                                        @else
                                            <div class="photo-placeholder" title="Tidak ada foto">
                                                <i class="bi bi-card-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($kat === 'Infrastruktur')
                                            <span class="badge-custom bg-primary-subtle text-primary border border-primary-subtle">
                                                <i class="bi bi-cone-striped"></i> Infrastruktur
                                            </span>
                                        @elseif ($kat === 'Kebersihan')
                                            <span class="badge-custom bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-trash3"></i> Kebersihan
                                            </span>
                                        @elseif ($kat === 'Keamanan')
                                            <span class="badge-custom bg-danger-subtle text-danger border border-danger-subtle">
                                                <i class="bi bi-shield-lock"></i> Keamanan
                                            </span>
                                        @elseif ($kat === 'Fasilitas Umum')
                                            <span class="badge-custom bg-info-subtle text-info-emphasis border border-info-subtle">
                                                <i class="bi bi-building"></i> Fasilitas Umum
                                            </span>
                                        @else
                                            <span class="badge-custom bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                <i class="bi bi-question-circle"></i> {{ $kat }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($urg === 'Tinggi')
                                            <span class="badge-custom bg-danger text-white shadow-sm">
                                                <i class="bi bi-fire"></i> Tinggi
                                            </span>
                                        @elseif ($urg === 'Sedang')
                                            <span class="badge-custom bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                <i class="bi bi-exclamation-circle"></i> Sedang
                                            </span>
                                        @elseif ($urg === 'Rendah')
                                            <span class="badge-custom bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-check-circle"></i> Rendah
                                            </span>
                                        @else
                                            <span class="badge-custom bg-secondary-subtle text-secondary border border-secondary-subtle">
                                                <i class="bi bi-dash-circle"></i> {{ $urg }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($pengaduan->status === 'selesai')
                                            <span class="badge-custom bg-success text-white shadow-sm">
                                                <i class="bi bi-check-all"></i> Selesai
                                            </span>
                                        @elseif ($pengaduan->status === 'diproses')
                                            <span class="badge-custom bg-primary text-white shadow-sm">
                                                <i class="bi bi-gear-wide-connected"></i> Diproses
                                            </span>
                                        @else
                                            <span class="badge-custom bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                                <i class="bi bi-clock-history"></i> Menunggu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1 text-nowrap"
                                                data-tanggal="{{ $pengaduan->created_at?->format('d M Y H:i') }} WIB"
                                                data-laporan="{{ $pengaduan->isi_laporan }}"
                                                data-kategori="{{ $kat }}"
                                                data-urgensi="{{ $urg }}"
                                                data-status="{{ $statusLabel }}"
                                                data-status-key="{{ $pengaduan->status }}"
                                                data-foto="{{ $fotoSrc ?? '' }}"
                                                onclick="showDetailModal(this)">
                                            <i class="bi bi-eye me-1"></i>Lihat Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                                        <h6 class="fw-bold mb-1">Belum Ada Laporan pada Filter Ini</h6>
                                        <p class="small mb-0">
                                            @if ($status_filter !== null)
                                                Belum ada pengaduan dengan status <strong>{{ ucfirst($status_filter) }}</strong>.
                                            @else
                                                Laporan yang dikirim warga akan tampil beserta hasil analisis AI dan statusnya di sini.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($riwayat_pengaduan->hasPages())
                    <div class="p-3 border-top bg-light d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                        <div class="small text-muted">
                            Menampilkan <strong>{{ $riwayat_pengaduan->firstItem() }}–{{ $riwayat_pengaduan->lastItem() }}</strong> dari <strong>{{ $riwayat_pengaduan->total() }}</strong> laporan
                        </div>
                        <div>
                            {{ $riwayat_pengaduan->fragment('riwayat')->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Footer info -->
            <div class="text-center mt-4 text-muted small">
                SmartLapor &bull; Sistem Layanan Pengaduan Masyarakat Otomatis Berbasis Kecerdasan Buatan
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Detail Pengaduan (Read-Only) -->
<div class="modal fade" id="detailPengaduanModal" tabindex="-1" aria-labelledby="detailPengaduanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-dark text-white">
                <h6 class="modal-title fw-bold mb-0" id="detailPengaduanLabel">
                    <i class="bi bi-file-text me-2 text-primary"></i>Detail Pengaduan & Status Terkini
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="text-muted small fw-semibold mb-1">Tanggal</div>
                        <div class="small fw-bold text-dark" id="detailTanggal">-</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small fw-semibold mb-1">Kategori AI</div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" id="detailKategori">-</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small fw-semibold mb-1">Urgensi AI</div>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" id="detailUrgensi">-</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small fw-semibold mb-1">Status</div>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" id="detailStatus">-</span>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="text-muted small fw-semibold mb-1">Isi Laporan Lengkap</div>
                    <div class="p-3 bg-light rounded-3 border text-dark small" id="detailLaporan" style="white-space: pre-wrap;">-</div>
                </div>

                <div id="detailFotoWrapper" class="d-none">
                    <div class="text-muted small fw-semibold mb-2">Foto Bukti</div>
                    <div class="text-center p-2 bg-light rounded-3 border">
                        <img id="detailFoto" src="" alt="Foto Bukti Pengaduan" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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

    // Pencarian cepat pada tabel riwayat halaman aktif
    const riwayatSearchInput = document.getElementById('riwayatSearchInput');
    if (riwayatSearchInput) {
        riwayatSearchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableRiwayat tbody tr');
            rows.forEach(function(row) {
                if (row.querySelector('td[colspan]')) {
                    return;
                }
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }

    // Modal detail pengaduan (read-only)
    function showDetailModal(element) {
        const tanggal = element.getAttribute('data-tanggal') || '-';
        const laporan = element.getAttribute('data-laporan') || '-';
        const kategori = element.getAttribute('data-kategori') || 'Tidak Diketahui';
        const urgensi = element.getAttribute('data-urgensi') || 'Tidak Diketahui';
        const status = element.getAttribute('data-status') || 'Menunggu';
        const statusKey = element.getAttribute('data-status-key') || 'menunggu';
        const foto = element.getAttribute('data-foto') || '';

        document.getElementById('detailTanggal').innerText = tanggal;
        document.getElementById('detailLaporan').innerText = laporan;
        document.getElementById('detailKategori').innerText = kategori;
        document.getElementById('detailUrgensi').innerText = urgensi;

        const statusBadge = document.getElementById('detailStatus');
        statusBadge.innerText = status;
        if (statusKey === 'selesai') {
            statusBadge.className = 'badge bg-success text-white';
        } else if (statusKey === 'diproses') {
            statusBadge.className = 'badge bg-primary text-white';
        } else {
            statusBadge.className = 'badge bg-warning-subtle text-warning-emphasis border border-warning-subtle';
        }

        const fotoWrapper = document.getElementById('detailFotoWrapper');
        const fotoImg = document.getElementById('detailFoto');
        if (foto) {
            fotoImg.src = foto;
            fotoWrapper.classList.remove('d-none');
        } else {
            fotoImg.removeAttribute('src');
            fotoWrapper.classList.add('d-none');
        }

        const modal = new bootstrap.Modal(document.getElementById('detailPengaduanModal'));
        modal.show();
    }
</script>

</body>
</html>
