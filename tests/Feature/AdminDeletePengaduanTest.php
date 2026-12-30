<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminDeletePengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_completed_pengaduan_and_its_photo(): void
    {
        $admin = User::factory()->admin()->create();
        $uploadsDir = public_path('uploads');
        File::ensureDirectoryExists($uploadsDir);

        $fileName = 'test_delete_'.uniqid().'.jpg';
        $filePath = $uploadsDir.DIRECTORY_SEPARATOR.$fileName;
        File::put($filePath, 'dummy image content');

        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Lampu jalan mati sudah diperbaiki',
            'foto' => $fileName,
            'kategori_ai' => 'Fasilitas Umum',
            'urgensi_ai' => 'Sedang',
            'status' => 'selesai',
        ]);

        try {
            $response = $this->actingAs($admin)->delete(route('pengaduan.destroy', $pengaduan));

            $response->assertRedirect(route('admin.pengaduan'));
            $response->assertSessionHas('success');
            $this->assertDatabaseMissing('pengaduans', ['id' => $pengaduan->id]);
            $this->assertFileDoesNotExist($filePath);
        } finally {
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
    }

    public function test_admin_cannot_delete_non_completed_pengaduan(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['menunggu', 'diproses'] as $status) {
            $pengaduan = Pengaduan::create([
                'isi_laporan' => "Laporan status {$status}",
                'status' => $status,
            ]);

            $response = $this->actingAs($admin)->delete(route('pengaduan.destroy', $pengaduan));

            $response->assertRedirect(route('admin.pengaduan'));
            $response->assertSessionHas('error');
            $this->assertDatabaseHas('pengaduans', ['id' => $pengaduan->id]);
        }
    }

    public function test_warga_cannot_delete_completed_pengaduan(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Sampah menumpuk sudah diangkut',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($warga)->delete(route('pengaduan.destroy', $pengaduan));

        $response->assertRedirect(route('lapor.create'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pengaduans', ['id' => $pengaduan->id]);
    }

    public function test_guest_cannot_delete_pengaduan(): void
    {
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Jalan rusak sudah ditambal',
            'status' => 'selesai',
        ]);

        $response = $this->delete(route('pengaduan.destroy', $pengaduan));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('pengaduans', ['id' => $pengaduan->id]);
    }

    public function test_admin_dashboard_enables_delete_button_only_for_completed_reports(): void
    {
        $admin = User::factory()->admin()->create();

        $selesai = Pengaduan::create([
            'isi_laporan' => 'Laporan selesai tampil',
            'status' => 'selesai',
        ]);

        $menunggu = Pengaduan::create([
            'isi_laporan' => 'Laporan menunggu tampil',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pengaduan'));

        $response->assertStatus(200);
        $response->assertSee('data-action="'.route('pengaduan.destroy', $selesai).'"', false);
        $response->assertDontSee('data-action="'.route('pengaduan.destroy', $menunggu).'"', false);
    }
}
