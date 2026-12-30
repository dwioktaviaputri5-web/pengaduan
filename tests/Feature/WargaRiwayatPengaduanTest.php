<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WargaRiwayatPengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_sees_riwayat_pengaduan_with_ai_results_and_status_badges(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        Pengaduan::create([
            'isi_laporan' => 'Lampu taman padam total di blok A',
            'kategori_ai' => 'Fasilitas Umum',
            'urgensi_ai' => 'Sedang',
            'status' => 'menunggu',
        ]);

        Pengaduan::create([
            'isi_laporan' => 'Pohon tumbang menutup akses jalan desa',
            'kategori_ai' => 'Infrastruktur',
            'urgensi_ai' => 'Tinggi',
            'status' => 'diproses',
        ]);

        $fotoPengaduan = Pengaduan::create([
            'isi_laporan' => 'Sampah pasar sudah dibersihkan petugas',
            'kategori_ai' => 'Kebersihan',
            'urgensi_ai' => 'Rendah',
            'status' => 'selesai',
            'foto' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==',
        ]);

        $response = $this->actingAs($warga)->get(route('lapor.create'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat & Status Pengaduan', false);
        $response->assertSee('Lampu taman padam total di blok A');
        $response->assertSee('Pohon tumbang menutup akses jalan desa');
        $response->assertSee('Sampah pasar sudah dibersihkan petugas');
        $response->assertSee('Infrastruktur');
        $response->assertSee('Fasilitas Umum');
        $response->assertSee('Kebersihan');
        $response->assertSee('Tinggi');
        $response->assertSee('Sedang');
        $response->assertSee('Rendah');
        $response->assertSee('Menunggu');
        $response->assertSee('Diproses');
        $response->assertSee('Selesai');
        $response->assertSee('Lihat Detail');
        $response->assertSee(route('pengaduan.foto', $fotoPengaduan), false);
        $response->assertDontSee('data:image/', false);

        $this->actingAs($warga)
            ->get(route('pengaduan.foto', $fotoPengaduan))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_guest_cannot_view_pengaduan_foto(): void
    {
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Foto privat warga',
            'status' => 'menunggu',
            'foto' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==',
        ]);

        $this->get(route('pengaduan.foto', $pengaduan))
            ->assertRedirect(route('login'));
    }

    public function test_warga_can_filter_riwayat_by_allowed_status_and_ignores_invalid_status(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        Pengaduan::create([
            'isi_laporan' => 'Laporan masih menunggu petugas',
            'status' => 'menunggu',
        ]);

        Pengaduan::create([
            'isi_laporan' => 'Laporan sedang diproses petugas',
            'status' => 'diproses',
        ]);

        Pengaduan::create([
            'isi_laporan' => 'Laporan sudah selesai ditangani',
            'status' => 'selesai',
        ]);

        $diproses = $this->actingAs($warga)->get(route('lapor.create', ['status' => 'diproses']));
        $diproses->assertStatus(200);
        $diproses->assertSee('Laporan sedang diproses petugas');
        $diproses->assertDontSee('Laporan masih menunggu petugas');
        $diproses->assertDontSee('Laporan sudah selesai ditangani');

        $selesai = $this->actingAs($warga)->get(route('lapor.create', ['status' => 'selesai']));
        $selesai->assertStatus(200);
        $selesai->assertSee('Laporan sudah selesai ditangani');
        $selesai->assertDontSee('Laporan masih menunggu petugas');
        $selesai->assertDontSee('Laporan sedang diproses petugas');

        $invalid = $this->actingAs($warga)->get(route('lapor.create', ['status' => 'sembarang']));
        $invalid->assertStatus(200);
        $invalid->assertSee('Laporan masih menunggu petugas');
        $invalid->assertSee('Laporan sedang diproses petugas');
        $invalid->assertSee('Laporan sudah selesai ditangani');
    }

    public function test_warga_page_is_read_only_and_contains_no_admin_actions(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Jalan rusak parah di depan balai',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($warga)->get(route('lapor.create'));

        $response->assertStatus(200);
        $response->assertDontSee(route('pengaduan.updateStatus', $pengaduan->id), false);
        $response->assertDontSee(route('pengaduan.destroy', $pengaduan), false);
        $response->assertDontSee('Ubah Status');
        $response->assertDontSee('Ya, Hapus Laporan');
        $response->assertDontSee('name="_method" value="PATCH"', false);
        $response->assertDontSee('name="_method" value="DELETE"', false);
    }

    public function test_warga_still_cannot_execute_admin_update_or_delete_routes(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Pipa bocor di simpang tiga',
            'status' => 'selesai',
        ]);

        $this->actingAs($warga)
            ->patch(route('pengaduan.updateStatus', $pengaduan->id), ['status' => 'diproses'])
            ->assertRedirect(route('lapor.create'))
            ->assertSessionHas('error');

        $this->actingAs($warga)
            ->delete(route('pengaduan.destroy', $pengaduan))
            ->assertRedirect(route('lapor.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengaduans', [
            'id' => $pengaduan->id,
            'status' => 'selesai',
        ]);
    }
}
