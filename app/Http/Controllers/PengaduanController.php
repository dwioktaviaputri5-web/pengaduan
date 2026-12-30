<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class PengaduanController extends Controller
{
    public function index()
    {
        $data_pengaduan = Pengaduan::latest()->get();

        return view('pengaduan.index', ['semua_pengaduan' => $data_pengaduan]);
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        // 1. Tambahkan ini agar PHP mau menunggu lebih lama (120 detik)
        set_time_limit(120);

        $request->validate([
            'isi_laporan' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:2048|nullable',
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $nama_foto);
        }

        $teks_keluhan = $request->isi_laporan;
        $prompt = 'Analisis teks keluhan warga ini: "'.$teks_keluhan.'". Tentukan kategori (Pilih satu: Infrastruktur, Kebersihan, Keamanan, Fasilitas Umum) dan tingkat urgensi (Pilih satu: Rendah, Sedang, Tinggi). Balas HANYA dengan format JSON persis seperti ini: {"kategori": "...", "urgensi": "..."} tanpa tambahan markdown.';

        $apiKey = env('GEMINI_API_KEY');
        $kategori_ai = 'Gagal Dianalisis';
        $urgensi_ai = 'Gagal Dianalisis';

        try {
            // 2. Tambahkan ->timeout(60) agar Guzzle Http juga ikut menunggu
            $response = Http::withoutVerifying()
                ->timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key='.$apiKey, [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                ]);

            if ($response->successful()) {
                $hasil = $response->json();
                $teks_ai = $hasil['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $teks_ai = str_replace(['```json', '```'], '', $teks_ai);
                $data_ai = json_decode(trim($teks_ai), true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    $kategori_ai = $data_ai['kategori'] ?? 'Tidak Diketahui';
                    $urgensi_ai = $data_ai['urgensi'] ?? 'Tidak Diketahui';
                }
            }
        } catch (\Exception $e) {
            // Error ditangkap agar tidak layar putih/hitam
        }

        Pengaduan::create([
            'isi_laporan' => $request->isi_laporan,
            'foto' => $nama_foto,
            'kategori_ai' => $kategori_ai,
            'urgensi_ai' => $urgensi_ai,
            'status' => 'menunggu',
        ]);

        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.pengaduan')->with('success', 'Laporan berhasil disimpan dan dianalisis AI.');
        }

        return redirect()->route('lapor.create')->with('success', 'Laporan Anda berhasil dikirim! AI telah menganalisis keluhan Anda dan petugas admin akan segera menindaklanjutinya.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status pengaduan #'.$id.' berhasil diubah menjadi '.strtoupper($request->status));
    }

    /**
     * Menghapus laporan pengaduan yang sudah berstatus selesai beserta file fotonya.
     */
    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        if ($pengaduan->status !== 'selesai') {
            return redirect()->route('admin.pengaduan')->with('error', 'Hanya laporan dengan status SELESAI yang dapat dihapus.');
        }

        if ($pengaduan->foto) {
            $photoPath = public_path('uploads/'.$pengaduan->foto);
            if (File::exists($photoPath)) {
                File::delete($photoPath);
            }
        }

        $pengaduanId = $pengaduan->id;
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan')->with('success', 'Laporan pengaduan #'.$pengaduanId.' berhasil dihapus.');
    }
}
