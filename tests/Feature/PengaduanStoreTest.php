<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PengaduanStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_submit_report_and_save_ai_analysis(): void
    {
        config([
            'services.gemini.key' => 'fake-test-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => '{"kategori":"Infrastruktur","urgensi":"Tinggi"}'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $warga = User::factory()->create(['role' => 'warga']);

        $response = $this->actingAs($warga)->post(route('lapor.store'), [
            'isi_laporan' => 'Pohon tumbang di jalan utama',
        ]);

        $response->assertRedirect(route('lapor.create'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pengaduans', [
            'isi_laporan' => 'Pohon tumbang di jalan utama',
            'kategori_ai' => 'Infrastruktur',
            'urgensi_ai' => 'Tinggi',
            'status' => 'menunggu',
        ]);
    }

    public function test_warga_can_still_submit_report_when_gemini_fails(): void
    {
        config([
            'services.gemini.key' => 'fake-test-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'Server busy'], 500),
        ]);

        $warga = User::factory()->create(['role' => 'warga']);

        $response = $this->actingAs($warga)->post(route('lapor.store'), [
            'isi_laporan' => 'Lampu jalan mati di RT 03',
        ]);

        $response->assertRedirect(route('lapor.create'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pengaduans', [
            'isi_laporan' => 'Lampu jalan mati di RT 03',
            'kategori_ai' => 'Gagal Dianalisis',
            'urgensi_ai' => 'Gagal Dianalisis',
            'status' => 'menunggu',
        ]);
    }

    public function test_warga_can_submit_report_without_gemini_key(): void
    {
        config(['services.gemini.key' => '']);
        Http::fake();

        $warga = User::factory()->create(['role' => 'warga']);

        $response = $this->actingAs($warga)->post(route('lapor.store'), [
            'isi_laporan' => 'Sampah menumpuk di taman kota',
        ]);

        $response->assertRedirect(route('lapor.create'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pengaduans', [
            'isi_laporan' => 'Sampah menumpuk di taman kota',
            'kategori_ai' => 'Gagal Dianalisis',
            'urgensi_ai' => 'Gagal Dianalisis',
        ]);
        Http::assertNothingSent();
    }

    public function test_photo_upload_uses_data_uri_on_vercel_and_renders_on_admin_dashboard(): void
    {
        config(['services.gemini.key' => '']);
        $_ENV['VERCEL'] = '1';

        try {
            $warga = User::factory()->create(['role' => 'warga']);
            $admin = User::factory()->admin()->create();
            $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true);
            $photo = UploadedFile::fake()->createWithContent('bukti.png', $pngBytes);

            $response = $this->actingAs($warga)->post(route('lapor.store'), [
                'isi_laporan' => 'Jalan berlubang parah',
                'foto' => $photo,
            ]);

            $response->assertRedirect(route('lapor.create'));
            $response->assertSessionHas('success');

            $pengaduan = Pengaduan::query()->firstOrFail();
            $this->assertNotNull($pengaduan->foto);
            $this->assertStringStartsWith('data:image/', $pengaduan->foto);

            $dashboard = $this->actingAs($admin)->get(route('admin.pengaduan'));
            $dashboard->assertStatus(200);
            $dashboard->assertSee(route('pengaduan.foto', $pengaduan), false);
            $dashboard->assertDontSee('data:image/', false);

            $photoResponse = $this->actingAs($admin)->get(route('pengaduan.foto', $pengaduan));
            $photoResponse->assertStatus(200);
            $photoResponse->assertHeader('Content-Type', 'image/png');
            $photoResponse->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertSame($pngBytes, $photoResponse->getContent());

            $pengaduan->update(['status' => 'selesai']);
            $deleteResponse = $this->actingAs($admin)->delete(route('pengaduan.destroy', $pengaduan));
            $deleteResponse->assertRedirect(route('admin.pengaduan'));
            $this->assertDatabaseMissing('pengaduans', ['id' => $pengaduan->id]);
        } finally {
            unset($_ENV['VERCEL']);
        }
    }

    public function test_admin_submitting_report_redirects_to_admin_dashboard(): void
    {
        config(['services.gemini.key' => '']);

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('lapor.store'), [
            'isi_laporan' => 'Saluran air tersumbat',
        ]);

        $response->assertRedirect(route('admin.pengaduan'));
        $response->assertSessionHas('success');
    }
}
