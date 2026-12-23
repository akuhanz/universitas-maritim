<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\PortalMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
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
            'rector_name' => 'Prof. Dr. Capt. Hendra Wijaya, M.Mar.',
            'sambutan' => "Menjaga tradisi bahari.\n\nMemimpin inovasi kelautan nusantara.",
            'visi' => 'Menjadi pusat unggulan pendidikan kemaritiman.',
            'misi' => "Misi pertama: mencetak taruna profesional.\nMisi kedua: riset kelautan berkelanjutan.",
        ], $overrides);
    }

    private function jpgUpload(string $name = 'rektor.jpg'): UploadedFile
    {
        return new UploadedFile(base_path('public/images/berita_utama.jpg'), $name, 'image/jpeg', null, true);
    }

    private function webpUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'rektor.webp',
            base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEADsD+JaQAA3AAAAAA')
        );
    }

    public function test_admin_dapat_mengubah_pengaturan_sambutan_visi_dan_misi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.pengaturan.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.pengaturan.index'))
            ->assertOk()
            ->assertSee('Pengaturan Sambutan')
            ->assertSee('rector_name');

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData())
            ->assertRedirect(route('admin.pengaturan.index'))
            ->assertSessionHas('status', 'Pengaturan berhasil disimpan.');

        foreach (['rector_name', 'sambutan', 'visi', 'misi'] as $key) {
            $this->assertDatabaseHas('settings', ['key' => $key]);
        }
        $this->assertSame('Prof. Dr. Capt. Hendra Wijaya, M.Mar.', Setting::where('key', 'rector_name')->value('value'));
        $this->assertSame(
            'Menjaga tradisi bahari.'."\n\n".'Memimpin inovasi kelautan nusantara.',
            Setting::where('key', 'sambutan')->value('value')
        );
        $this->assertSame(
            "Misi pertama: mencetak taruna profesional.\nMisi kedua: riset kelautan berkelanjutan.",
            Setting::where('key', 'misi')->value('value')
        );
    }

    public function test_foto_rektor_diunggah_dan_tampil_di_beranda(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData([
                'rector_photo' => $this->jpgUpload(),
            ]))
            ->assertRedirect(route('admin.pengaturan.index'));

        $photo = Setting::where('key', 'rector_photo')->value('value');
        $this->assertStringStartsWith(PortalMedia::RECTOR_PREFIX, $photo);
        Storage::disk('public')->assertExists($photo);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photo), false);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData([
                'rector_photo' => $this->webpUpload(),
            ]))
            ->assertRedirect(route('admin.pengaturan.index'));

        $newPhoto = Setting::where('key', 'rector_photo')->value('value');
        $this->assertStringEndsWith('.webp', $newPhoto);
        $this->assertNotSame($photo, $newPhoto);
        Storage::disk('public')->assertMissing($photo);
        Storage::disk('public')->assertExists($newPhoto);
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData(['rector_name' => '']))
            ->assertSessionHasErrors(['rector_name']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData(['sambutan' => '']))
            ->assertSessionHasErrors(['sambutan']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData(['visi' => '']))
            ->assertSessionHasErrors(['visi']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData(['misi' => '']))
            ->assertSessionHasErrors(['misi']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->validData([
                'rector_photo' => UploadedFile::fake()->create('rektor.gif', 10, 'image/gif'),
            ]))
            ->assertSessionHasErrors(['rector_photo']);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_editor_ditolak_pada_pengaturan(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get(route('admin.pengaturan.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.pengaturan.update'), $this->validData())
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.pengaturan.index'), false);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $this->get(route('admin.pengaturan.index'))->assertRedirect(route('login'));
        $this->put(route('admin.pengaturan.update'), $this->validData())->assertRedirect(route('login'));

        $this->assertDatabaseCount('settings', 0);
    }
}
