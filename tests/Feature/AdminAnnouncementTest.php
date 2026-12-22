<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Capt. Budi Santoso',
            'email' => 'admin@umsk.ac.id',
            'password' => 'rahasia-admin-2026',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    private function editor(): User
    {
        return User::factory()->create([
            'name' => 'Editor Portal',
            'email' => 'editor@umsk.ac.id',
            'password' => 'rahasia-editor-2026',
            'role' => User::ROLE_EDITOR,
        ]);
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Jadwal Pendaftaran Taruna Baru',
            'content' => "Pendaftaran dibuka mulai 1 Maret 2027.\n\nSiapkan dokumen persyaratan.",
            'published_at' => '2027-04-01T09:30',
        ], $overrides);
    }

    public function test_editor_dan_admin_dapat_mengakses_crud_pengumuman(): void
    {
        foreach ([$this->editor(), $this->admin()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee(route('admin.pengumuman.index'), false)
                ->assertSee(route('admin.pengumuman.create'), false);

            $this->actingAs($user)
                ->get(route('admin.pengumuman.index'))
                ->assertOk()
                ->assertSee('Daftar Pengumuman Resmi')
                ->assertSee('Tambah Pengumuman');

            $this->actingAs($user)
                ->get(route('admin.pengumuman.create'))
                ->assertOk()
                ->assertSee('Tambah Pengumuman Resmi Baru')
                ->assertDontSee('name="image"', false);

            $this->actingAs($user)
                ->post(route('admin.pengumuman.store'), $this->validData(['title' => 'Pengumuman '.$user->role]))
                ->assertRedirect(route('admin.pengumuman.index'))
                ->assertSessionHas('status', 'Pengumuman berhasil ditambahkan.');
        }

        $this->assertDatabaseCount('announcements', 2);
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $announcement = Announcement::create($this->validData() + ['user_id' => $this->admin()->id]);

        $this->get(route('admin.pengumuman.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pengumuman.create'))->assertRedirect(route('login'));
        $this->post(route('admin.pengumuman.store'), $this->validData())->assertRedirect(route('login'));
        $this->get(route('admin.pengumuman.edit', $announcement))->assertRedirect(route('login'));
        $this->put(route('admin.pengumuman.update', $announcement), $this->validData())->assertRedirect(route('login'));
        $this->delete(route('admin.pengumuman.destroy', $announcement))->assertRedirect(route('login'));

        $this->assertDatabaseCount('announcements', 1);
    }

    public function test_daftar_mendukung_pencarian_dan_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 8 pengumuman')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Pembukaan Seleksi Penerimaan Taruna Baru');

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index', ['q' => 'Beasiswa']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 pengumuman')
            ->assertSee('Daftar Penerima Beasiswa Ikatan Dinas');

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 6–8 dari 8 pengumuman')
            ->assertSee('Halaman 2 dari 2');
    }

    public function test_user_id_diisi_dari_akun_login_dan_dipertahankan_saat_ubah(): void
    {
        $editor = $this->editor();
        $admin = $this->admin();

        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), $this->validData(['title' => 'Pengumuman Editor']));

        $announcement = Announcement::firstOrFail();
        $this->assertSame($editor->id, $announcement->user_id);
        $this->assertSame('pengumuman-editor', $announcement->slug);

        $this->actingAs($admin)
            ->put(route('admin.pengumuman.update', $announcement), $this->validData(['title' => 'Pengumuman Diperbarui']))
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('status', 'Pengumuman berhasil diperbarui.');

        $announcement->refresh();
        $this->assertSame($editor->id, $announcement->user_id);
        $this->assertSame('pengumuman-editor', $announcement->slug);
        $this->assertSame('Pengumuman Diperbarui', $announcement->title);
    }

    public function test_slug_unik_otomatis_untuk_judul_sama(): void
    {
        $editor = $this->editor();
        $admin = $this->admin();

        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), $this->validData(['title' => 'Judul Sama']));
        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData(['title' => 'Judul Sama']));

        $this->assertDatabaseHas('announcements', ['title' => 'Judul Sama', 'slug' => 'judul-sama']);
        $this->assertDatabaseHas('announcements', ['title' => 'Judul Sama', 'slug' => 'judul-sama-2']);
    }

    public function test_published_at_kosong_diisi_waktu_sekarang_dan_tanggal_kustom_tersimpan(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData(['published_at' => null]));

        $announcement = Announcement::firstOrFail();
        $this->assertNotNull($announcement->published_at);
        $this->assertTrue($announcement->published_at->diffInSeconds(now()) <= 5);

        $this->actingAs($admin)
            ->put(route('admin.pengumuman.update', $announcement), $this->validData(['published_at' => '2027-05-12T14:45']));

        $announcement->refresh();
        $this->assertSame('2027-05-12 14:45:00', $announcement->published_at->format('Y-m-d H:i:s'));

        $this->actingAs($admin)
            ->put(route('admin.pengumuman.update', $announcement), $this->validData(['published_at' => '']));

        $announcement->refresh();
        $this->assertSame('2027-05-12 14:45:00', $announcement->published_at->format('Y-m-d H:i:s'));
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData(['title' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['title']);

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData(['content' => '']))
            ->assertSessionHasErrors(['content']);

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData(['published_at' => 'bukan-tanggal']))
            ->assertSessionHasErrors(['published_at']);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_admin_dapat_menghapus_pengumuman(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->validData());

        $announcement = Announcement::firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pengumuman.index'))
            ->assertSee(route('admin.pengumuman.destroy', $announcement), false);

        $this->actingAs($admin)
            ->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('status', 'Pengumuman berhasil dihapus.');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }
}
