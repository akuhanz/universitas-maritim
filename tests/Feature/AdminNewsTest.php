<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use App\Support\PortalMedia;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.default' => 'local']);
        Storage::fake('public');
    }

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
            'title' => 'Simposium Maritim Khatulistiwa 2026',
            'content' => "Paragraf pertama berita.\n\nParagraf kedua berita.",
            'published_at' => '2027-04-01T09:30',
        ], $overrides);
    }

    private function jpgUpload(string $name = 'sampul.jpg'): UploadedFile
    {
        return new UploadedFile(base_path('public/images/berita_utama.jpg'), $name, 'image/jpeg', null, true);
    }

    private function webpUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'sampul.webp',
            base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEADsD+JaQAA3AAAAAA')
        );
    }

    private function largeJpgUpload(): UploadedFile
    {
        return new UploadedFile(
            base_path('public/images/berita_utama.jpg'),
            'besar.jpg',
            'image/jpeg',
            null,
            true
        );
    }

    public function test_editor_dan_admin_dapat_mengakses_crud_berita(): void
    {
        foreach ([$this->editor(), $this->admin()] as $user) {
            $this->actingAs($user)
                ->get(route('admin.dashboard'))
                ->assertOk()
                ->assertSee(route('admin.berita.index'), false)
                ->assertSee(route('admin.berita.create'), false);

            $this->actingAs($user)
                ->get(route('admin.berita.index'))
                ->assertOk()
                ->assertSee('Daftar Berita Kampus')
                ->assertSee('Tambah Berita');

            $this->actingAs($user)
                ->get(route('admin.berita.create'))
                ->assertOk()
                ->assertSee('Tambah Berita Kampus Baru');

            $this->actingAs($user)
                ->post(route('admin.berita.store'), $this->validData(['title' => 'Berita '.$user->role]))
                ->assertRedirect(route('admin.berita.index'))
                ->assertSessionHas('status', 'Berita berhasil ditambahkan.');
        }

        $this->assertDatabaseCount('news', 2);
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $article = News::create($this->validData() + ['user_id' => $this->admin()->id]);

        $this->get(route('admin.berita.index'))->assertRedirect(route('login'));
        $this->get(route('admin.berita.create'))->assertRedirect(route('login'));
        $this->post(route('admin.berita.store'), $this->validData())->assertRedirect(route('login'));
        $this->get(route('admin.berita.edit', $article))->assertRedirect(route('login'));
        $this->put(route('admin.berita.update', $article), $this->validData())->assertRedirect(route('login'));
        $this->delete(route('admin.berita.destroy', $article))->assertRedirect(route('login'));

        $this->assertDatabaseCount('news', 1);
    }

    public function test_daftar_mendukung_pencarian_dan_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 9 berita')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Simposium Maritim Khatulistiwa 2026');

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'Simposium']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 berita')
            ->assertDontSee('Halaman 2 dari 2');

        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 6–9 dari 9 berita')
            ->assertSee('Halaman 2 dari 2');
    }

    public function test_user_id_diisi_dari_akun_login_dan_dipertahankan_saat_ubah(): void
    {
        $editor = $this->editor();
        $admin = $this->admin();

        $this->actingAs($editor)
            ->post(route('admin.berita.store'), $this->validData(['title' => 'Berita Editor']))
            ->assertRedirect(route('admin.berita.index'));

        $article = News::firstOrFail();
        $this->assertSame($editor->id, $article->user_id);
        $this->assertSame('berita-editor', $article->slug);

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $article), $this->validData(['title' => 'Berita Editor Diperbarui']))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status', 'Berita berhasil diperbarui.');

        $article->refresh();
        $this->assertSame($editor->id, $article->user_id);
        $this->assertSame('berita-editor', $article->slug);
        $this->assertSame('Berita Editor Diperbarui', $article->title);
    }

    public function test_slug_unik_otomatis_untuk_judul_sama(): void
    {
        $editor = $this->editor();
        $admin = $this->admin();

        $this->actingAs($editor)
            ->post(route('admin.berita.store'), $this->validData(['title' => 'Judul Sama']));
        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['title' => 'Judul Sama']));

        $this->assertDatabaseHas('news', ['title' => 'Judul Sama', 'slug' => 'judul-sama']);
        $this->assertDatabaseHas('news', ['title' => 'Judul Sama', 'slug' => 'judul-sama-2']);
    }

    public function test_published_at_kosong_diisi_waktu_sekarang_dan_tanggal_kustom_tersimpan(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['published_at' => null]));

        $article = News::firstOrFail();
        $this->assertNotNull($article->published_at);
        $this->assertTrue($article->published_at->diffInSeconds(now()) <= 5);

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $article), $this->validData(['published_at' => '2027-05-12T14:45']));

        $article->refresh();
        $this->assertSame('2027-05-12 14:45:00', $article->published_at->format('Y-m-d H:i:s'));

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $article), $this->validData(['published_at' => '']));

        $article->refresh();
        $this->assertSame('2027-05-12 14:45:00', $article->published_at->format('Y-m-d H:i:s'));
    }

    public function test_unggah_gambar_berita_tersimpan_di_disk_dan_tampil_di_publik(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)
            ->post(route('admin.berita.store'), $this->validData(['image' => $this->jpgUpload()]))
            ->assertRedirect(route('admin.berita.index'));

        $article = News::firstOrFail();
        $this->assertNotNull($article->image);
        $this->assertStringStartsWith(PortalMedia::NEWS_PREFIX, $article->image);
        Storage::disk('public')->assertExists($article->image);

        $this->get(route('berita.show', $article->slug))
            ->assertOk()
            ->assertSee($article->image, false);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee($article->image, false);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee($article->image, false);
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['title' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['title']);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['content' => '']))
            ->assertSessionHasErrors(['content']);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['published_at' => 'bukan-tanggal']))
            ->assertSessionHasErrors(['published_at']);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData([
                'image' => UploadedFile::fake()->create('sampul.gif', 100, 'image/gif'),
            ]))
            ->assertSessionHasErrors(['image']);

        $largeContent = file_get_contents(base_path('public/images/berita_utama.jpg')).str_repeat(chr(0), 2 * 1024 * 1024);
        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData([
                'image' => UploadedFile::fake()->createWithContent('besar.jpg', $largeContent),
            ]))
            ->assertSessionHasErrors(['image']);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_ubah_dengan_webp_menghapus_gambar_lama(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['image' => $this->jpgUpload()]))
            ->assertRedirect(route('admin.berita.index'));

        $article = News::firstOrFail();
        $oldImage = $article->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $article), $this->validData(['image' => $this->webpUpload()]))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status', 'Berita berhasil diperbarui.');

        $article->refresh();
        $this->assertStringEndsWith('.webp', $article->image);
        Storage::disk('public')->assertExists($article->image);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_admin_dapat_menghapus_berita_beserta_gambarnya(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->validData(['image' => $this->jpgUpload()]));

        $article = News::firstOrFail();
        $image = $article->image;

        $this->actingAs($admin)
            ->get(route('admin.berita.index'))
            ->assertSee(route('admin.berita.destroy', $article), false);

        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $article))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status', 'Berita berhasil dihapus.');

        $this->assertDatabaseMissing('news', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($image);
    }
}
