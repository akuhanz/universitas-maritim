<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\User;
use App\Support\PortalMedia;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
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

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laboratorium Navigasi Elektronik',
            'description' => 'Laboratorium praktik ECDIS, radar, dan GMDSS.',
        ], $overrides);
    }

    private function jpgUpload(string $name = 'fasilitas.jpg'): UploadedFile
    {
        return new UploadedFile(base_path('public/images/berita_utama.jpg'), $name, 'image/jpeg', null, true);
    }

    private function webpUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'fasilitas.webp',
            base64_decode('UklGRiIAAABXRUJQVlA4IBYAAAAwAQCdASoBAAEADsD+JaQAA3AAAAAA')
        );
    }

    private function largeJpgUpload(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'besar.jpg',
            file_get_contents(base_path('public/images/berita_utama.jpg')).str_repeat(chr(0), 2 * 1024 * 1024 + 1024)
        );
    }

    public function test_admin_dapat_mengelola_crud_fasilitas_dengan_gambar(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee(route('admin.fasilitas.index'), false)
            ->assertSee(route('admin.fasilitas.create'), false);

        $this->actingAs($admin)->get(route('admin.fasilitas.index'))->assertOk()
            ->assertSee('Daftar Fasilitas Kampus');

        $this->actingAs($admin)->get(route('admin.fasilitas.create'))->assertOk()
            ->assertSee('Tambah Fasilitas Kampus Baru');

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), $this->validData() + ['image' => $this->jpgUpload()])
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil ditambahkan.');

        $facility = Facility::firstOrFail();
        $this->assertSame('laboratorium-navigasi-elektronik', $facility->slug);
        $this->assertStringStartsWith(PortalMedia::FACILITY_PREFIX, $facility->image);
        Storage::disk('public')->assertExists($facility->image);

        $this->get(route('fasilitas.show', $facility->slug))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($facility->image), false);

        $oldImage = $facility->image;
        $this->actingAs($admin)
            ->put(route('admin.fasilitas.update', $facility), $this->validData(['name' => 'Laboratorium Navigasi']) + ['image' => $this->webpUpload()])
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil diperbarui.');

        $facility->refresh();
        $this->assertSame('Laboratorium Navigasi', $facility->name);
        $this->assertSame('laboratorium-navigasi-elektronik', $facility->slug);
        $this->assertStringEndsWith('.webp', $facility->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($facility->image);

        $this->actingAs($admin)
            ->delete(route('admin.fasilitas.destroy', $facility))
            ->assertRedirect(route('admin.fasilitas.index'))
            ->assertSessionHas('status', 'Fasilitas berhasil dihapus.');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($facility->image);
    }

    public function test_slug_unik_otomatis_dan_pencarian_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), $this->validData(['name' => 'Nama Sama']));
        $this->actingAs($admin)->post(route('admin.fasilitas.store'), $this->validData(['name' => 'Nama Sama']));

        $this->assertDatabaseHas('facilities', ['name' => 'Nama Sama', 'slug' => 'nama-sama']);
        $this->assertDatabaseHas('facilities', ['name' => 'Nama Sama', 'slug' => 'nama-sama-2']);

        $this->actingAs($admin)
            ->get(route('admin.fasilitas.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 8 fasilitas')
            ->assertSee('Halaman 1 dari 2');

        $this->actingAs($admin)
            ->get(route('admin.fasilitas.index', ['q' => 'Full Mission']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 fasilitas')
            ->assertSee('Full Mission Bridge Simulator');
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), $this->validData(['name' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['name']);

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), $this->validData(['description' => '']))
            ->assertSessionHasErrors(['description']);

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), $this->validData() + [
                'image' => UploadedFile::fake()->create('fasilitas.gif', 10, 'image/gif'),
            ])
            ->assertSessionHasErrors(['image']);

        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), $this->validData() + [
                'image' => $this->largeJpgUpload(),
            ])
            ->assertSessionHasErrors(['image']);

        $this->assertDatabaseCount('facilities', 0);
    }
}
