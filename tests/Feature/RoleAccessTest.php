<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/pengaduan');

        $response->assertRedirect('/login');
    }

    public function test_warga_cannot_access_admin_dashboard_and_is_redirected_to_lapor(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $response = $this->actingAs($warga)->get('/admin/pengaduan');

        $response->assertRedirect('/lapor');
        $response->assertSessionHas('error');
    }

    public function test_warga_cannot_update_pengaduan_status(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Jalan rusak parah',
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($warga)->patch("/admin/pengaduan/{$pengaduan->id}/status", [
            'status' => 'diproses',
        ]);

        $response->assertRedirect('/lapor');
        $response->assertSessionHas('error');
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/pengaduan');

        $response->assertStatus(200);
        $response->assertSee('Daftar Pengaduan Masuk');
    }

    public function test_warga_can_access_lapor_page(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $response = $this->actingAs($warga)->get('/lapor');

        $response->assertStatus(200);
        $response->assertSee('Formulir Pengaduan Warga');
    }

    public function test_login_redirects_warga_to_lapor(): void
    {
        $warga = User::factory()->create([
            'email' => 'warga.test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'warga',
        ]);

        $response = $this->post('/login', [
            'email' => 'warga.test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/lapor');
        $this->assertAuthenticatedAs($warga);
    }

    public function test_login_redirects_admin_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.test@example.com',
            'password' => bcrypt('admin123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin.test@example.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/pengaduan');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_login_redirects_to_admin_dashboard_even_when_intended_url_is_lapor(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.intended@example.com',
            'password' => bcrypt('admin123'),
        ]);

        $this->get('/lapor')->assertRedirect('/login');

        $response = $this->post('/login', [
            'email' => 'admin.intended@example.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin/pengaduan');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_dashboard_generates_https_form_actions_behind_https_proxy(): void
    {
        $admin = User::factory()->admin()->create();
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Tes proxy HTTPS',
            'status' => 'selesai',
        ]);

        $response = $this->actingAs($admin)
            ->withHeader('X-Forwarded-Proto', 'https')
            ->get('/admin/pengaduan');

        $response->assertStatus(200);
        $response->assertSee('action="https://', false);
        $response->assertSee("/admin/pengaduan/{$pengaduan->id}/status", false);
        $response->assertSee('data-action="https://', false);
        $response->assertDontSee('action="http://', false);
    }

    public function test_admin_can_update_pengaduan_status_to_diproses_and_selesai(): void
    {
        $admin = User::factory()->admin()->create();
        $pengaduan = Pengaduan::create([
            'isi_laporan' => 'Uji ubah status admin',
            'status' => 'menunggu',
        ]);

        foreach (['diproses', 'selesai'] as $nextStatus) {
            $response = $this->actingAs($admin)
                ->withHeader('X-Forwarded-Proto', 'https')
                ->patch(route('pengaduan.updateStatus', $pengaduan->id), [
                    'status' => $nextStatus,
                ]);

            $response->assertRedirect(route('admin.pengaduan'));
            $response->assertSessionHas('success');
            $this->assertDatabaseHas('pengaduans', [
                'id' => $pengaduan->id,
                'status' => $nextStatus,
            ]);
        }
    }
}
