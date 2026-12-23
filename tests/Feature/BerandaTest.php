<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::factory()->create(['role' => 'editor']);
        $this->seed(PortalContentSeeder::class);
    }

    public function test_beranda_menampilkan_seluruh_bagian_utama(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Mencetak Perwira', false);
        $response->assertSee('Sambutan Rektor');
        $response->assertSee('Visi &amp; Misi Institusi', false);
        $response->assertSee('Program Studi Unggulan');
        $response->assertSee('Pelatihan Bahari Terdekat');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Daftar Pengumuman');
        $response->assertSee('Fasilitas Kampus Maritim');
    }

    public function test_kartu_pelatihan_menggunakan_label_lihat_detail(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Lihat Detail');
        $response->assertDontSee('Daftar Pelatihan');
    }

    public function test_tidak_memakai_tailwind_cdn_dan_memakai_alpine_navbar(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertSee('x-data="{ open: false }"', false);
        $response->assertSee('id="mobile-drawer"', false);
    }

    public function test_tamu_melihat_tautan_masuk_ke_login(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('>Masuk</span>', false);
        $response->assertSee(route('login'), false);
        $response->assertDontSee(route('admin.dashboard'), false);
    }

    public function test_pengguna_login_melihat_tautan_dashboard(): void
    {
        $editor = User::firstWhere('role', 'editor');

        $response = $this->actingAs($editor)->get('/');

        $response->assertStatus(200);
        $response->assertSee('>Dashboard</span>', false);
        $response->assertSee(route('admin.dashboard'), false);
        $response->assertDontSee(route('login'), false);
    }
}
