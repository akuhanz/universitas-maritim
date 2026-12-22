<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Capt. Budi Santoso',
            'email' => 'admin@umsk.ac.id',
            'password' => 'rahasia-admin-2026',
            'role' => User::ROLE_ADMIN,
        ], $attributes));
    }

    private function editor(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Editor Portal',
            'email' => 'editor@umsk.ac.id',
            'password' => 'rahasia-editor-2026',
            'role' => User::ROLE_EDITOR,
        ], $attributes));
    }

    public function test_admin_dapat_login(): void
    {
        $admin = $this->admin();
        RateLimiter::clear(Str::lower($admin->email).'|127.0.0.1');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia-admin-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Ringkasan Modul');
    }

    public function test_editor_dapat_login_dan_mengakses_dashboard(): void
    {
        $editor = $this->editor();
        RateLimiter::clear(Str::lower($editor->email).'|127.0.0.1');

        $this->post('/login', [
            'email' => $editor->email,
            'password' => 'rahasia-editor-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Editor Konten');
        $this->get('/admin/pengguna')->assertForbidden();
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/pengguna')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_menolak_kredensial_salah(): void
    {
        $admin = $this->admin();
        RateLimiter::clear(Str::lower($admin->email).'|127.0.0.1');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'kata-sandi-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_editor_ditolak_pada_manajemen_pengguna(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get('/admin/pengguna')
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Editor Konten')
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_admin_dapat_mengakses_manajemen_pengguna(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/pengguna')
            ->assertOk()
            ->assertSee('Manajemen Pengguna');
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Anda telah keluar dari panel admin.');

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_tidak_ada_registrasi_publik(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_percobaan_login_dibatasi(): void
    {
        $admin = $this->admin();
        $key = Str::lower($admin->email).'|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $admin->email,
                'password' => 'kata-sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'rahasia-admin-2026',
        ])
            ->assertStatus(429)
            ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi beberapa saat.']);

        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_jumlah_data_tiap_modul(): void
    {
        $this->admin();
        $this->editor();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs(User::firstWhere('role', User::ROLE_ADMIN))
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('counts', [
                'maritime_courses' => 9,
                'ship_schedules' => 8,
                'news' => 9,
                'announcements' => 8,
                'study_programs' => 6,
                'facilities' => 6,
            ])
            ->assertSee('Pelatihan Bahari')
            ->assertSee('Jadwal Kapal Latih')
            ->assertSee('Berita Kampus')
            ->assertSee('Pengumuman Resmi')
            ->assertSee('Program Studi')
            ->assertSee('Fasilitas Kampus')
            ->assertSee('2 akun pengguna')
            ->assertSee('5 pengaturan konten');
    }
}
