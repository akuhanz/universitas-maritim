<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use App\Models\User;
use App\Support\PortalMedia;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMaritimeCourseTest extends TestCase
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
            'title' => 'Basic Safety Training (BST)',
            'category' => 'Keselamatan',
            'description' => 'Pelatihan keselamatan dasar di kolam latih.',
            'requirements' => "WNI minimal usia 18 tahun\nSurat keterangan sehat",
            'duration_days' => 5,
            'quota' => 24,
            'is_published' => '1',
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
        return UploadedFile::fake()->createWithContent(
            'besar.jpg',
            file_get_contents(base_path('public/images/berita_utama.jpg')).str_repeat(chr(0), 2 * 1024 * 1024 + 1024)
        );
    }

    public function test_editor_ditolak_pada_seluruh_crud_pelatihan_bahari(): void
    {
        $editor = $this->editor();
        $course = MaritimeCourse::create($this->validData());

        $this->actingAs($editor)
            ->get(route('admin.pelatihan-bahari.index'))->assertForbidden();
        $this->get(route('admin.pelatihan-bahari.create'))->assertForbidden();
        $this->post(route('admin.pelatihan-bahari.store'), $this->validData())->assertForbidden();
        $this->get(route('admin.pelatihan-bahari.edit', $course))->assertForbidden();
        $this->put(route('admin.pelatihan-bahari.update', $course), $this->validData())->assertForbidden();
        $this->delete(route('admin.pelatihan-bahari.destroy', $course))->assertForbidden();

        $this->assertSame(1, MaritimeCourse::count());
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $course = MaritimeCourse::create($this->validData());

        $this->get(route('admin.pelatihan-bahari.index'))->assertRedirect(route('login'));
        $this->get(route('admin.pelatihan-bahari.create'))->assertRedirect(route('login'));
        $this->post(route('admin.pelatihan-bahari.store'), $this->validData())->assertRedirect(route('login'));
        $this->get(route('admin.pelatihan-bahari.edit', $course))->assertRedirect(route('login'));
        $this->put(route('admin.pelatihan-bahari.update', $course), $this->validData())->assertRedirect(route('login'));
        $this->delete(route('admin.pelatihan-bahari.destroy', $course))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_daftar_mendukung_pencarian_filter_dan_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $response = $this->actingAs($admin)
            ->get(route('admin.pelatihan-bahari.index'))
            ->assertOk()
            ->assertViewHas('courses', fn ($paginator) => $paginator->total() === 9
                && $paginator->perPage() === 5
                && $paginator->count() === 5)
            ->assertSee('Menampilkan 1–5 dari 9 pelatihan')
            ->assertSee('Halaman 1 dari 2');

        $first = MaritimeCourse::query()->orderBy('id')->firstOrFail();
        $this->get(route('admin.pelatihan-bahari.index', ['q' => $first->title]))
            ->assertOk()
            ->assertViewHas('courses', fn ($paginator) => $paginator->contains('id', $first->id));

        $category = $first->category;
        $this->get(route('admin.pelatihan-bahari.index', ['kategori' => $category]))
            ->assertOk()
            ->assertViewHas('courses', fn ($paginator) => $paginator->total() === MaritimeCourse::where('category', $category)->count()
                && $paginator->every(fn (MaritimeCourse $item): bool => $item->category === $category));
    }

    public function test_admin_dapat_menambah_pelatihan_dengan_gambar_dan_slug_unik_otomatis(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.pelatihan-bahari.create'))
            ->assertOk()
            ->assertSee('Tambah Pelatihan Bahari Baru');

        $this->post(route('admin.pelatihan-bahari.store'), array_merge($this->validData(), [
            'image' => $this->jpgUpload(),
        ]))
            ->assertRedirect(route('admin.pelatihan-bahari.index'))
            ->assertSessionHas('status', 'Pelatihan bahari berhasil ditambahkan.');

        $course = MaritimeCourse::query()->firstOrFail();
        $this->assertSame('basic-safety-training-bst', $course->slug);
        $this->assertNotNull($course->image);
        Storage::disk('public')->assertExists($course->image);
        $this->assertStringContainsString('/storage/'.$course->image, (string) PortalMedia::url($course->image));

        $this->post(route('admin.pelatihan-bahari.store'), $this->validData())
            ->assertRedirect(route('admin.pelatihan-bahari.index'));

        $this->assertSame(2, MaritimeCourse::count());
        $this->assertSame('basic-safety-training-bst-2', MaritimeCourse::query()->latest('id')->firstOrFail()->slug);
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.pelatihan-bahari.store'), $this->validData([
            'title' => str_repeat('a', 151),
            'duration_days' => 0,
            'quota' => 0,
            'description' => '',
            'requirements' => '',
        ]))->assertSessionHasErrors(['title', 'duration_days', 'quota', 'description', 'requirements']);

        $this->post(route('admin.pelatihan-bahari.store'), array_merge($this->validData(), [
            'image' => $this->largeJpgUpload(),
        ]))->assertSessionHasErrors('image');

        $this->post(route('admin.pelatihan-bahari.store'), array_merge($this->validData(), [
            'image' => UploadedFile::fake()->createWithContent(
                'sampul.gif',
                base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7')
            ),
        ]))->assertSessionHasErrors('image');

        $this->assertSame(0, MaritimeCourse::count());
    }

    public function test_ubah_tanpa_ganti_gambar_mempertahankan_slug_dan_gambar(): void
    {
        $course = MaritimeCourse::create(array_merge($this->validData(), [
            'image' => PortalMedia::storeImage($this->jpgUpload('lama.jpg')),
        ]));
        $oldImage = $course->image;

        $this->actingAs($this->admin())
            ->get(route('admin.pelatihan-bahari.edit', $course))
            ->assertOk()
            ->assertSee('Ubah Pelatihan Bahari');

        $this->put(route('admin.pelatihan-bahari.update', $course), $this->validData([
            'title' => 'Advanced Safety Training',
            'duration_days' => 7,
            'is_published' => '0',
        ]))
            ->assertRedirect(route('admin.pelatihan-bahari.index'))
            ->assertSessionHas('status', 'Pelatihan bahari berhasil diperbarui.');

        $course->refresh();
        $this->assertSame('basic-safety-training-bst', $course->slug);
        $this->assertSame('Advanced Safety Training', $course->title);
        $this->assertSame(7, $course->duration_days);
        $this->assertFalse($course->is_published);
        $this->assertSame($oldImage, $course->image);
        Storage::disk('public')->assertExists($oldImage);
    }

    public function test_ubah_dengan_webp_menghapus_gambar_lama(): void
    {
        $course = MaritimeCourse::create(array_merge($this->validData(), [
            'image' => PortalMedia::storeImage($this->jpgUpload('lama.jpg')),
        ]));
        $oldImage = $course->image;

        $this->actingAs($this->admin())
            ->put(route('admin.pelatihan-bahari.update', $course), array_merge($this->validData(), [
                'image' => $this->webpUpload(),
            ]))
            ->assertRedirect(route('admin.pelatihan-bahari.index'));

        $course->refresh();
        $this->assertNotSame($oldImage, $course->image);
        $this->assertStringEndsWith('.webp', (string) $course->image);
        Storage::disk('public')->assertExists($course->image);
        Storage::disk('public')->assertMissing($oldImage);
    }

    public function test_admin_dapat_menghapus_pelatihan_dan_gambarnya(): void
    {
        $course = MaritimeCourse::create(array_merge($this->validData(), [
            'image' => PortalMedia::storeImage($this->jpgUpload()),
        ]));
        $image = $course->image;

        $this->actingAs($this->admin())
            ->delete(route('admin.pelatihan-bahari.destroy', $course))
            ->assertRedirect(route('admin.pelatihan-bahari.index'))
            ->assertSessionHas('status', 'Pelatihan bahari berhasil dihapus.');

        $this->assertDatabaseMissing('maritime_courses', ['id' => $course->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_pelatihan_yang_masih_punya_jadwal_tidak_dapat_dihapus(): void
    {
        $course = MaritimeCourse::create($this->validData());
        ShipSchedule::create([
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Latih Khatulistiwa I',
            'departure_port' => 'Pontianak',
            'start_date' => '2027-01-12',
            'end_date' => '2027-01-16',
            'status' => 'dijadwalkan',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.pelatihan-bahari.destroy', $course))
            ->assertRedirect()
            ->assertSessionHas('error', 'Pelatihan tidak dapat dihapus karena masih memiliki jadwal kapal latih.');

        $this->assertDatabaseHas('maritime_courses', ['id' => $course->id]);
    }

    public function test_gambar_unggahan_dan_aset_seeder_tampil_di_detail_publik(): void
    {
        $uploaded = MaritimeCourse::create(array_merge($this->validData([
            'title' => 'Pelatihan Unggahan',
        ]), [
            'image' => PortalMedia::storeImage($this->jpgUpload()),
        ]));
        $seeded = MaritimeCourse::create(array_merge($this->validData([
            'title' => 'Pelatihan Seeder',
        ]), [
            'image' => 'images/fasilitas_kolam_latih.jpg',
        ]));

        $this->get(route('pelatihan-bahari.show', $uploaded->slug))
            ->assertOk()
            ->assertSee((string) PortalMedia::url($uploaded->image));

        $this->get(route('pelatihan-bahari.show', $seeded->slug))
            ->assertOk()
            ->assertSee(asset('images/fasilitas_kolam_latih.jpg'));
    }
}
