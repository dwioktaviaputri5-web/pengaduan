<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class PengaduanController extends Controller
{
    public function index(): View
    {
        $data_pengaduan = Pengaduan::query()
            ->select(['id', 'isi_laporan', 'kategori_ai', 'urgensi_ai', 'status', 'created_at'])
            ->selectRaw("CASE WHEN foto IS NOT NULL AND foto <> '' THEN 1 ELSE 0 END AS has_foto")
            ->latest()
            ->get();

        return view('pengaduan.index', ['semua_pengaduan' => $data_pengaduan]);
    }

    public function create(Request $request): View
    {
        $allowedStatuses = ['menunggu', 'diproses', 'selesai'];
        $requestedStatus = strtolower((string) $request->query('status', ''));
        $statusFilter = in_array($requestedStatus, $allowedStatuses, true) ? $requestedStatus : null;

        $countsByStatus = Pengaduan::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $statusCounts = [
            'semua' => (int) $countsByStatus->sum(),
            'menunggu' => (int) ($countsByStatus['menunggu'] ?? 0),
            'diproses' => (int) ($countsByStatus['diproses'] ?? 0),
            'selesai' => (int) ($countsByStatus['selesai'] ?? 0),
        ];

        $riwayatQuery = Pengaduan::query()
            ->select(['id', 'isi_laporan', 'kategori_ai', 'urgensi_ai', 'status', 'created_at'])
            ->selectRaw("CASE WHEN foto IS NOT NULL AND foto <> '' THEN 1 ELSE 0 END AS has_foto")
            ->latest();

        if ($statusFilter !== null) {
            $riwayatQuery->where('status', $statusFilter);
        }

        $riwayatPengaduan = $riwayatQuery->paginate(10)->withQueryString();

        return view('pengaduan.create', [
            'riwayat_pengaduan' => $riwayatPengaduan,
            'status_counts' => $statusCounts,
            'status_filter' => $statusFilter,
        ]);
    }

    /**
     * Melayani foto pengaduan secara terpisah agar HTML halaman tetap ringan (menghindari batas payload Vercel).
     */
    public function foto(Pengaduan $pengaduan): Response|RedirectResponse|BinaryFileResponse
    {
        $foto = (string) ($pengaduan->foto ?? '');

        if ($foto === '') {
            abort(404);
        }

        if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return redirect()->away($foto);
        }

        if (str_starts_with($foto, 'data:image/')) {
            if (! preg_match('/^data:(image\/(?:jpeg|jpg|png|gif|webp));base64,(.+)$/si', $foto, $matches)) {
                abort(404);
            }

            $mimeType = strtolower($matches[1]) === 'image/jpg' ? 'image/jpeg' : strtolower($matches[1]);
            $binary = base64_decode($matches[2], true);

            if ($binary === false) {
                abort(404);
            }

            return response($binary, 200, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'private, max-age=86400',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        $safeFilename = basename($foto);
        $photoPath = public_path('uploads/'.$safeFilename);

        if (! File::exists($photoPath)) {
            abort(404);
        }

        return response()->file($photoPath, [
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(60);
        }

        $validated = $request->validate([
            'isi_laporan' => 'required|string',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048|nullable',
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            try {
                $nama_foto = $this->storePhoto($request->file('foto'));
            } catch (Throwable $e) {
                Log::error('Gagal menyimpan foto pengaduan.', [
                    'error' => $e->getMessage(),
                ]);

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal memproses foto bukti. Silakan coba lagi atau kirim laporan tanpa foto.');
            }
        }

        $analisisAi = $this->analyzeComplaintWithAi($validated['isi_laporan']);

        try {
            Pengaduan::create([
                'isi_laporan' => $validated['isi_laporan'],
                'foto' => $nama_foto,
                'kategori_ai' => $analisisAi['kategori'],
                'urgensi_ai' => $analisisAi['urgensi'],
                'status' => 'menunggu',
            ]);
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan laporan pengaduan ke database.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan laporan ke server. Silakan coba beberapa saat lagi.');
        }

        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.pengaduan')->with('success', 'Laporan berhasil disimpan dan dianalisis AI.');
        }

        return redirect()->route('lapor.create')->with('success', 'Laporan Anda berhasil dikirim! AI telah menganalisis keluhan Anda dan petugas admin akan segera menindaklanjutinya.');
    }

    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pengaduan')->with('success', 'Status pengaduan #'.$id.' berhasil diubah menjadi '.strtoupper($request->status));
    }

    /**
     * Menghapus laporan pengaduan yang sudah berstatus selesai beserta file fotonya.
     */
    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        if ($pengaduan->status !== 'selesai') {
            return redirect()->route('admin.pengaduan')->with('error', 'Hanya laporan dengan status SELESAI yang dapat dihapus.');
        }

        if ($pengaduan->foto && ! $this->isEmbeddedOrExternalPhoto($pengaduan->foto)) {
            $photoPath = public_path('uploads/'.$pengaduan->foto);
            if (File::exists($photoPath)) {
                File::delete($photoPath);
            }
        }

        $pengaduanId = $pengaduan->id;
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan')->with('success', 'Laporan pengaduan #'.$pengaduanId.' berhasil dihapus.');
    }

    /**
     * Menyimpan foto ke public/uploads saat filesystem bisa ditulis, atau sebagai data URI di environment read-only (misalnya Vercel).
     */
    private function storePhoto(UploadedFile $file): string
    {
        $uploadsDir = public_path('uploads');
        $isVercel = isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']);
        $canWriteLocal = ! $isVercel && (is_dir($uploadsDir) ? is_writable($uploadsDir) : is_writable(public_path()));

        if ($canWriteLocal) {
            $namaFoto = time().'_'.preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($uploadsDir, $namaFoto);

            return $namaFoto;
        }

        $mimeType = $file->getMimeType() ?: 'image/jpeg';
        $contents = File::get($file->getRealPath());

        return 'data:'.$mimeType.';base64,'.base64_encode($contents);
    }

    /**
     * Menganalisis teks keluhan menggunakan Gemini API dan selalu mengembalikan fallback aman bila gagal.
     *
     * @return array{kategori: string, urgensi: string}
     */
    private function analyzeComplaintWithAi(string $complaintText): array
    {
        $fallback = [
            'kategori' => 'Gagal Dianalisis',
            'urgensi' => 'Gagal Dianalisis',
        ];

        $apiKey = (string) config('services.gemini.key', '');
        if ($apiKey === '') {
            Log::warning('GEMINI_API_KEY belum dikonfigurasi.');

            return $fallback;
        }

        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
        $prompt = 'Analisis teks keluhan warga ini: "'.$complaintText.'". Tentukan kategori (Pilih satu: Infrastruktur, Kebersihan, Keamanan, Fasilitas Umum) dan tingkat urgensi (Pilih satu: Rendah, Sedang, Tinggi). Balas HANYA dengan format JSON persis seperti ini: {"kategori": "...", "urgensi": "..."} tanpa tambahan markdown.';

        try {
            $response = Http::withoutVerifying()
                ->connectTimeout(5)
                ->timeout(20)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post('https://generativelanguage.googleapis.com/v1beta/models/'.$model.':generateContent?key='.$apiKey, [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini API mengembalikan status gagal.', [
                    'model' => $model,
                    'status' => $response->status(),
                ]);

                return $fallback;
            }

            $hasil = $response->json();
            $teksAi = (string) ($hasil['candidates'][0]['content']['parts'][0]['text'] ?? '');
            $teksAi = str_replace(['```json', '```'], '', $teksAi);
            $dataAi = json_decode(trim($teksAi), true);

            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($dataAi)) {
                return $fallback;
            }

            return [
                'kategori' => (string) ($dataAi['kategori'] ?? 'Tidak Diketahui'),
                'urgensi' => (string) ($dataAi['urgensi'] ?? 'Tidak Diketahui'),
            ];
        } catch (Throwable $e) {
            Log::warning('Analisis Gemini AI gagal.', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            return $fallback;
        }
    }

    private function isEmbeddedOrExternalPhoto(string $photo): bool
    {
        return str_starts_with($photo, 'data:image/')
            || str_starts_with($photo, 'http://')
            || str_starts_with($photo, 'https://');
    }
}
