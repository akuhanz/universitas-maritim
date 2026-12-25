<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShipScheduleTest extends TestCase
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

    private function course(array $overrides = []): MaritimeCourse
    {
        return MaritimeCourse::create(array_merge([
            'title' => 'Pelatihan Publik Alpha',
            'slug' => 'pelatihan-publik-alpha',
            'category' => 'Keselamatan',
            'description' => 'Deskripsi pelatihan publik.',
            'requirements' => "WNI minimal usia 18 tahun\nSurat keterangan sehat",
            'duration_days' => 5,
            'quota' => 24,
            'is_published' => true,
        ], $overrides));
    }

    private function validData(MaritimeCourse $course): array
    {
        return [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Latih Samudra IV',
            'departure_port' => 'Pelabuhan Dwikora Pontianak',
            'start_date' => '2027-04-01',
            'end_date' => '2027-04-05',
            'status' => 'dijadwalkan',
        ];
    }

    private function createSchedule(?MaritimeCourse $course = null, array $overrides = []): ShipSchedule
    {
        $course ??= $this->course();

        return ShipSchedule::create(array_merge($this->validData($course), $overrides));
    }

    public function test_editor_ditolak_pada_seluruh_crud_jadwal_kapal_latih(): void
    {
        $editor = $this->editor();
        $course = $this->course();
        $schedule = $this->createSchedule($course);
        $data = $this->validData($course);

        $this->actingAs($editor)
            ->get(route('admin.jadwal-kapal.index'))->assertForbidden();
        $this->actingAs($editor)
            ->get(route('admin.jadwal-kapal.create'))->assertForbidden();
        $this->actingAs($editor)
            ->post(route('admin.jadwal-kapal.store'), $data)->assertForbidden();
        $this->actingAs($editor)
            ->get(route('admin.jadwal-kapal.edit', $schedule))->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.jadwal-kapal.update', $schedule), $data)->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.jadwal-kapal.destroy', $schedule))->assertForbidden();

        $this->assertDatabaseCount('ship_schedules', 1);
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $course = $this->course();
        $schedule = $this->createSchedule($course);

        $this->get(route('admin.jadwal-kapal.index'))->assertRedirect(route('login'));
        $this->get(route('admin.jadwal-kapal.create'))->assertRedirect(route('login'));
        $this->post(route('admin.jadwal-kapal.store'), $this->validData($course))->assertRedirect(route('login'));
        $this->get(route('admin.jadwal-kapal.edit', $schedule))->assertRedirect(route('login'));
        $this->delete(route('admin.jadwal-kapal.destroy', $schedule))->assertRedirect(route('login'));
    }

    public function test_daftar_mendukung_pencarian_filter_status_dan_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 8 jadwal')
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('18 Desember 2026')
            ->assertSee('KM Latih Khatulistiwa I');

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index', ['q' => 'Nusantara III']))
            ->assertOk()
            ->assertSee('Menampilkan 1–2 dari 2 jadwal')
            ->assertSee('Pelabuhan Tanjung Priok – Kep. Seribu')
            ->assertDontSee('KM Latih Khatulistiwa I');

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index', ['q' => 'Radar']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 jadwal')
            ->assertSee('Galangan Kapal Pontianak')
            ->assertSee('Dibatalkan');

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index', ['status' => 'berlangsung']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 jadwal')
            ->assertSee('Berlangsung')
            ->assertDontSee('Galangan Kapal Pontianak');

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index', ['q' => 'Nusantara III', 'status' => 'dibatalkan']))
            ->assertOk()
            ->assertSee('Tidak ada jadwal yang cocok');

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 6–8 dari 8 jadwal')
            ->assertSee('Halaman 2 dari 2');
    }

    public function test_admin_dapat_menambah_jadwal_dan_tampil_di_publik(): void
    {
        $admin = $this->admin();
        $course = $this->course();

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), $this->validData($course))
            ->assertRedirect(route('admin.jadwal-kapal.index'))
            ->assertSessionHas('status', 'Jadwal kapal latih berhasil ditambahkan.');

        $this->assertDatabaseHas('ship_schedules', [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Latih Samudra IV',
            'departure_port' => 'Pelabuhan Dwikora Pontianak',
            'start_date' => '2027-04-01',
            'end_date' => '2027-04-05',
            'status' => 'dijadwalkan',
        ]);

        $this->get(route('jadwal-kapal.index'))
            ->assertOk()
            ->assertSee('KM Latih Samudra IV')
            ->assertSee('01 April 2027')
            ->assertSee('05 April 2027');
    }

    public function test_tanggal_selesai_sebelum_mulai_ditolak_dan_hari_sama_diperbolehkan(): void
    {
        $admin = $this->admin();
        $course = $this->course();

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['end_date' => '2027-03-31']))
            ->assertSessionHasErrors(['end_date']);
        $this->assertDatabaseCount('ship_schedules', 0);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['end_date' => '2027-04-01']))
            ->assertRedirect(route('admin.jadwal-kapal.index'));
        $this->assertDatabaseCount('ship_schedules', 1);
    }

    public function test_tambah_start_date_sebelum_hari_ini_ditolak(): void
    {
        $admin = $this->admin();
        $course = $this->course();
        $today = Carbon::now('Asia/Makassar')->toDateString();
        $yesterday = Carbon::now('Asia/Makassar')->subDay()->toDateString();

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), [
                'start_date' => $yesterday,
                'end_date' => $yesterday,
            ]))
            ->assertSessionHasErrors(['start_date']);
        $this->assertDatabaseCount('ship_schedules', 0);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), [
                'start_date' => $today,
                'end_date' => $today,
            ]))
            ->assertRedirect(route('admin.jadwal-kapal.index'));
        $this->assertDatabaseCount('ship_schedules', 1);
    }

    public function test_ubah_mempertahankan_start_date_lama_tapi_menolak_start_date_lebih_awal(): void
    {
        $admin = $this->admin();
        $course = $this->course();
        $yesterday = Carbon::now('Asia/Makassar')->subDay()->toDateString();

        $past = $this->createSchedule($course, [
            'ship_name' => 'KM Latih Masa Lalu',
            'start_date' => $yesterday,
            'end_date' => $yesterday,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.jadwal-kapal.update', $past), array_merge($this->validData($course), [
                'ship_name' => 'KM Latih Masa Lalu',
                'start_date' => $yesterday,
                'end_date' => $yesterday,
            ]))
            ->assertRedirect(route('admin.jadwal-kapal.index'));

        $this->assertDatabaseHas('ship_schedules', [
            'id' => $past->id,
            'start_date' => $yesterday,
        ]);

        $schedule = $this->createSchedule($course, ['ship_name' => 'KM Latih Samudra IV']);

        $this->actingAs($admin)
            ->put(route('admin.jadwal-kapal.update', $schedule), array_merge($this->validData($course), [
                'start_date' => $yesterday,
                'end_date' => $yesterday,
            ]))
            ->assertSessionHasErrors(['start_date']);

        $this->assertDatabaseHas('ship_schedules', [
            'id' => $schedule->id,
            'start_date' => '2027-04-01',
        ]);
    }

    public function test_form_menampilkan_attr_min_tanggal(): void
    {
        $admin = $this->admin();
        $course = $this->course();
        $today = Carbon::now('Asia/Makassar')->toDateString();

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.create'))
            ->assertOk()
            ->assertSee('min="'.$today.'"', false);

        $schedule = $this->createSchedule($course);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.edit', $schedule))
            ->assertOk()
            ->assertSee('min="'.$today.'"', false)
            ->assertSee('min="2027-04-01"', false);

        $yesterday = Carbon::now('Asia/Makassar')->subDay()->toDateString();
        $past = $this->createSchedule($course, [
            'ship_name' => 'KM Latih Masa Lalu',
            'start_date' => $yesterday,
            'end_date' => $yesterday,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.edit', $past))
            ->assertOk()
            ->assertSee('min="'.$yesterday.'"', false);
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();
        $course = $this->course();
        $draft = $this->course([
            'title' => 'Pelatihan Draf Beta',
            'slug' => 'pelatihan-draf-beta',
            'is_published' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['status' => 'menunggu']))
            ->assertSessionHasErrors(['status']);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['ship_name' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['ship_name']);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['departure_port' => '']))
            ->assertSessionHasErrors(['departure_port']);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['maritime_course_id' => $draft->id]))
            ->assertSessionHasErrors(['maritime_course_id']);

        $this->actingAs($admin)
            ->post(route('admin.jadwal-kapal.store'), array_merge($this->validData($course), ['maritime_course_id' => 999999]))
            ->assertSessionHasErrors(['maritime_course_id']);

        $this->assertDatabaseCount('ship_schedules', 0);
    }

    public function test_form_tambah_hanya_menampilkan_pelatihan_dipublikasikan(): void
    {
        $admin = $this->admin();
        $this->course(['title' => 'Pelatihan Publik Alpha', 'slug' => 'pelatihan-publik-alpha']);
        $this->course(['title' => 'Pelatihan Draf Beta', 'slug' => 'pelatihan-draf-beta', 'is_published' => false]);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.create'))
            ->assertOk()
            ->assertSee('Pelatihan Publik Alpha')
            ->assertDontSee('Pelatihan Draf Beta')
            ->assertSee('Dijadwalkan')
            ->assertSee('Berlangsung')
            ->assertSee('Selesai')
            ->assertSee('Dibatalkan')
            ->assertViewHas('courses', fn ($courses) => $courses->count() === 1);
    }

    public function test_ubah_mempertahankan_pelatihan_lama_yang_kini_draf(): void
    {
        $admin = $this->admin();
        $course = $this->course();
        $draft = $this->course([
            'title' => 'Pelatihan Draf Beta',
            'slug' => 'pelatihan-draf-beta',
            'is_published' => false,
        ]);
        $schedule = $this->createSchedule($course);

        $course->update(['is_published' => false]);

        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.edit', $schedule))
            ->assertOk()
            ->assertSee('Pelatihan Publik Alpha')
            ->assertDontSee('Pelatihan Draf Beta');

        $data = [
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Latih Samudra V',
            'departure_port' => 'Pelabuhan Semayang Balikpapan',
            'start_date' => '2027-05-10',
            'end_date' => '2027-05-10',
            'status' => 'selesai',
        ];

        $this->actingAs($admin)
            ->put(route('admin.jadwal-kapal.update', $schedule), $data)
            ->assertRedirect(route('admin.jadwal-kapal.index'))
            ->assertSessionHas('status', 'Jadwal kapal latih berhasil diperbarui.');

        $this->assertDatabaseHas('ship_schedules', [
            'id' => $schedule->id,
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Latih Samudra V',
            'status' => 'selesai',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.jadwal-kapal.update', $schedule), array_merge($data, ['maritime_course_id' => $draft->id]))
            ->assertSessionHasErrors(['maritime_course_id']);
    }

    public function test_admin_dapat_menghapus_jadwal_kapal_latih(): void
    {
        $admin = $this->admin();
        $schedule = $this->createSchedule();

        $this->actingAs($admin)
            ->delete(route('admin.jadwal-kapal.destroy', $schedule))
            ->assertRedirect(route('admin.jadwal-kapal.index'))
            ->assertSessionHas('status', 'Jadwal kapal latih berhasil dihapus.');

        $this->assertDatabaseMissing('ship_schedules', ['id' => $schedule->id]);
    }
}
