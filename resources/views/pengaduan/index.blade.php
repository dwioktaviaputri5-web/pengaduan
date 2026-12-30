<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Lapor - Dashboard Admin</title>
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
            background-color: #f4f6fa;
            color: #2d3748;
        }

        .navbar-brand-custom {
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.06) !important;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.35rem;
        }

        .table-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .table > :not(caption) > * > * {
            padding: 1rem 1.15rem;
            vertical-align: middle;
        }

        .table thead th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .badge-custom {
            font-weight: 600;
            padding: 0.45rem 0.75rem;
            border-radius: 8px;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Foto Thumbnail */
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
            transform: scale(1.1);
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

        .search-box {
            border-radius: 10px;
            padding: 0.6rem 1rem;
            border: 1px solid #e2e8f0;
        }
        .search-box:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
            border-color: #3b82f6;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom d-flex align-items-center gap-2" href="/admin/pengaduan">
            <span class="badge bg-primary rounded-3 p-2"><i class="bi bi-robot"></i></span>
            <span>Smart<span class="text-primary">Lapor</span></span>
        </a>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <span class="badge bg-dark-subtle text-light border border-secondary px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                <i class="bi bi-stars text-warning"></i> AI Gemini 3.5 Active
            </span>
            <a href="/lapor" class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-plus-circle"></i>
                <span>Form Lapor Warga</span>
            </a>
            @auth
                <div class="d-flex align-items-center gap-2 ms-2">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-2">
                        <i class="bi bi-shield-lock me-1"></i>Admin
                    </span>
                    <span class="text-white small d-none d-lg-inline fw-semibold">
                        {{ Auth::user()->name }}
                    </span>
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-2 rounded-3" title="Keluar">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<div class="container my-4">

    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h3 class="fw-bold mb-1">Daftar Pengaduan Masuk</h3>
            <p class="text-muted mb-0">Semua laporan warga telah diklasifikasi secara otomatis oleh Kecerdasan Buatan (AI).</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a href="/admin/pengaduan" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
            <div class="bg-success text-white rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-check-lg fs-5"></i>
            </div>
            <div>
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-3 mb-4" role="alert">
            <div class="bg-danger text-white rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-exclamation-triangle-fill fs-6"></i>
            </div>
            <div>
                <strong>Gagal!</strong> {{ session('error') }}
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- KPI / Statistics Cards -->
    @php
        $totalLaporan = $semua_pengaduan->count();
        $urgensiTinggi = $semua_pengaduan->where('urgensi_ai', 'Tinggi')->count();
        $aiBerhasil = $semua_pengaduan->where('kategori_ai', '!=', 'Gagal Dianalisis')->whereNotNull('kategori_ai')->count();
        $menunggu = $semua_pengaduan->where('status', 'menunggu')->count();
        $diproses = $semua_pengaduan->where('status', 'diproses')->count();
        $selesai = $semua_pengaduan->where('status', 'selesai')->count();
    @endphp

    <div class="row g-3 mb-4">
        <!-- Total Laporan -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Total Pengaduan</div>
                        <h3 class="fw-bold mb-0 mt-1">{{ $totalLaporan }}</h3>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-inbox-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Urgensi Tinggi -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Urgensi Tinggi</div>
                        <h3 class="fw-bold mb-0 mt-1 text-danger">{{ $urgensiTinggi }}</h3>
                    </div>
                    <div class="stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teranalisis AI -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">AI Berhasil Analisis</div>
                        <h3 class="fw-bold mb-0 mt-1 text-success">{{ $aiBerhasil }}</h3>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-robot"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menunggu Tindakan -->
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold">Status Menunggu</div>
                        <h3 class="fw-bold mb-0 mt-1 text-warning">{{ $menunggu }}</h3>
                        <div class="text-muted small mt-1">
                            <span class="text-primary fw-semibold">{{ $diproses }}</span> proses &bull; <span class="text-success fw-semibold">{{ $selesai }}</span> selesai
                        </div>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card table-card shadow-sm">
        <!-- Search & Filter Controls -->
        <div class="card-header bg-white py-3 border-0">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0 search-box" placeholder="Cari keluhan atau kata kunci...">
                    </div>
                </div>
                <div class="col-md-7 text-md-end text-muted small">
                    Menampilkan <strong id="visibleCount">{{ $totalLaporan }}</strong> dari <strong>{{ $totalLaporan }}</strong> data
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tablePengaduan">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th style="width: 80px;">Foto</th>
                        <th style="width: 140px;">Tanggal</th>
                        <th>Isi Laporan</th>
                        <th style="width: 180px;">Kategori AI</th>
                        <th style="width: 160px;">Urgensi AI</th>
                        <th style="width: 210px;">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($semua_pengaduan as $index => $pengaduan)
                    <tr>
                        <td class="text-center fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            @if ($pengaduan->foto)
                                @php
                                    $fotoSrc = str_starts_with($pengaduan->foto, 'data:image/') || str_starts_with($pengaduan->foto, 'http://') || str_starts_with($pengaduan->foto, 'https://')
                                        ? $pengaduan->foto
                                        : '/uploads/'.$pengaduan->foto;
                                @endphp
                                <img src="{{ $fotoSrc }}"
                                     alt="Bukti Foto"
                                     class="photo-thumb"
                                     data-src="{{ $fotoSrc }}"
                                     data-desc="{{ $pengaduan->isi_laporan }}"
                                     onclick="showImageModal(this)"
                                     title="Klik untuk perbesar">
                            @else
                                <div class="photo-placeholder" title="Tidak ada foto">
                                    <i class="bi bi-card-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $pengaduan->created_at->format('d M Y') }}</div>
                            <div class="text-muted small">{{ $pengaduan->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td>
                            <div class="fw-medium text-dark laporan-text">{{ $pengaduan->isi_laporan }}</div>
                        </td>
                        <td>
                            @php
                                $kat = $pengaduan->kategori_ai;
                            @endphp
                            @if ($kat == 'Infrastruktur')
                                <span class="badge-custom bg-primary-subtle text-primary border border-primary-subtle">
                                    <i class="bi bi-cone-striped"></i> Infrastruktur
                                </span>
                            @elseif ($kat == 'Kebersihan')
                                <span class="badge-custom bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-trash3"></i> Kebersihan
                                </span>
                            @elseif ($kat == 'Keamanan')
                                <span class="badge-custom bg-danger-subtle text-danger border border-danger-subtle">
                                    <i class="bi bi-shield-lock"></i> Keamanan
                                </span>
                            @elseif ($kat == 'Fasilitas Umum')
                                <span class="badge-custom bg-info-subtle text-info-emphasis border border-info-subtle">
                                    <i class="bi bi-building"></i> Fasilitas Umum
                                </span>
                            @else
                                <span class="badge-custom bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    <i class="bi bi-question-circle"></i> {{ $kat ?? 'Tidak Diketahui' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @php
                                $urg = $pengaduan->urgensi_ai;
                            @endphp
                            @if ($urg == 'Tinggi')
                                <span class="badge-custom bg-danger text-white shadow-sm">
                                    <i class="bi bi-fire"></i> Tinggi
                                </span>
                            @elseif ($urg == 'Sedang')
                                <span class="badge-custom bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                    <i class="bi bi-exclamation-circle"></i> Sedang
                                </span>
                            @elseif ($urg == 'Rendah')
                                <span class="badge-custom bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle"></i> Rendah
                                </span>
                            @else
                                <span class="badge-custom bg-secondary-subtle text-secondary border border-secondary-subtle">
                                    <i class="bi bi-dash-circle"></i> {{ $urg ?? 'Tidak Diketahui' }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="dropdown">
                                    <button class="btn btn-sm dropdown-toggle badge-custom text-nowrap d-inline-flex align-items-center gap-1 border-0 shadow-sm
                                        {{ $pengaduan->status == 'selesai' ? 'bg-success text-white' : ($pengaduan->status == 'diproses' ? 'bg-primary text-white' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle') }}" 
                                        type="button" 
                                        data-bs-toggle="dropdown" 
                                        data-bs-boundary="viewport"
                                        aria-expanded="false"
                                        title="Klik untuk ubah status">
                                        @if ($pengaduan->status == 'selesai')
                                            <i class="bi bi-check-all"></i> SELESAI
                                        @elseif ($pengaduan->status == 'diproses')
                                            <i class="bi bi-gear-wide-connected"></i> DIPROSES
                                        @else
                                            <i class="bi bi-clock-history"></i> MENUNGGU
                                        @endif
                                        <i class="bi bi-chevron-down ms-1" style="font-size: 0.7rem;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2" style="min-width: 180px;">
                                        <li class="dropdown-header small text-uppercase text-muted fw-bold px-2 py-1">Ubah Status:</li>
                                        <li>
                                            <form action="{{ route('pengaduan.updateStatus', $pengaduan->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="menunggu">
                                                <button type="submit" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ $pengaduan->status == 'menunggu' ? 'active fw-bold' : '' }}" {{ $pengaduan->status == 'menunggu' ? 'disabled' : '' }}>
                                                    <i class="bi bi-clock-history {{ $pengaduan->status == 'menunggu' ? '' : 'text-warning' }}"></i> Menunggu
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('pengaduan.updateStatus', $pengaduan->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="diproses">
                                                <button type="submit" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ $pengaduan->status == 'diproses' ? 'active fw-bold' : '' }}" {{ $pengaduan->status == 'diproses' ? 'disabled' : '' }}>
                                                    <i class="bi bi-gear-wide-connected {{ $pengaduan->status == 'diproses' ? '' : 'text-primary' }}"></i> Diproses
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('pengaduan.updateStatus', $pengaduan->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 {{ $pengaduan->status == 'selesai' ? 'active fw-bold' : '' }}" {{ $pengaduan->status == 'selesai' ? 'disabled' : '' }}>
                                                    <i class="bi bi-check-all {{ $pengaduan->status == 'selesai' ? '' : 'text-success' }}"></i> Selesai
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>

                                @if ($pengaduan->status === 'selesai')
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1 d-inline-flex align-items-center justify-content-center"
                                            title="Hapus laporan selesai"
                                            data-action="{{ route('pengaduan.destroy', $pengaduan) }}"
                                            data-laporan="{{ \Illuminate\Support\Str::limit($pengaduan->isi_laporan, 80) }}"
                                            onclick="showDeleteModal(this)">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                @else
                                    <span class="d-inline-block" tabindex="0" title="Laporan hanya dapat dihapus jika status sudah SELESAI">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1 d-inline-flex align-items-center justify-content-center opacity-50"
                                                disabled>
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                            <h6 class="fw-bold">Belum Ada Pengaduan Masuk</h6>
                            <p class="small mb-3">Klik tombol di bawah untuk membuat simulasi laporan warga.</p>
                            <a href="/lapor" class="btn btn-primary btn-sm rounded-3">
                                <i class="bi bi-plus-circle me-1"></i> Buat Laporan Sekarang
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Foto Preview -->
<div class="modal fade" id="fotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold"><i class="bi bi-image me-2 text-primary"></i>Foto Bukti Laporan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img id="modalImg" src="" alt="Bukti Foto" class="img-fluid rounded-3 shadow-sm mb-3" style="max-height: 400px; width: 100%; object-fit: contain;">
                <p id="modalDesc" class="text-muted small mb-0 fst-italic"></p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold text-danger"><i class="bi bi-trash3-fill me-2"></i>Konfirmasi Hapus Laporan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-2 text-dark">Apakah Anda yakin ingin menghapus laporan yang sudah selesai ini secara permanen?</p>
                <div class="p-3 bg-light rounded-3 border small text-muted fst-italic" id="deleteLaporanText"></div>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-3 px-3 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Search filter function
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tablePengaduan tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(keyword)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        document.getElementById('visibleCount').innerText = visibleCount;
    });

    // Image modal preview
    function showImageModal(element) {
        document.getElementById('modalImg').src = element.getAttribute('data-src');
        document.getElementById('modalDesc').innerText = '"' + element.getAttribute('data-desc') + '"';
        const modal = new bootstrap.Modal(document.getElementById('fotoModal'));
        modal.show();
    }

    // Delete confirmation modal
    function showDeleteModal(button) {
        document.getElementById('deleteForm').action = button.getAttribute('data-action');
        document.getElementById('deleteLaporanText').innerText = '"' + button.getAttribute('data-laporan') + '"';
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>

</body>
</html>
