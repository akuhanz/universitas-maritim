<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleBoundaryTest extends TestCase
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

    public function test_editor_tetap_ditolak_pada_modul_khusus_admin(): void
    {
        $admin = $this->admin();
        $editor = $this->editor();
        $course = MaritimeCourse::create([
            'title' => 'Pelatihan Uji',
            'slug' => 'pelatihan-uji',
            'category' => 'Keselamatan',
            'description' => 'Deskripsi.',
            'requirements' => 'Persyaratan.',
            'duration_days' => 3,
            'quota' => 20,
            'is_published' => true,
        ]);
        $schedule = ShipSchedule::create([
            'maritime_course_id' => $course->id,
            'ship_name' => 'KM Uji',
            'departure_port' => 'Pelabuhan Uji',
            'start_date' => '2027-06-01',
            'end_date' => '2027-06-03',
            'status' => 'dijadwalkan',
        ]);

        $adminOnlyGetRoutes = [
            route('admin.pelatihan-bahari.index'),
            route('admin.pelatihan-bahari.create'),
            route('admin.pelatihan-bahari.edit', $course),
            route('admin.jadwal-kapal.index'),
            route('admin.jadwal-kapal.create'),
            route('admin.jadwal-kapal.edit', $schedule),
            route('admin.pengaturan.index'),
            route('admin.users.index'),
            route('admin.users.create'),
        ];

        foreach ($adminOnlyGetRoutes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.pelatihan-bahari.store'), [
                'title' => 'Dilarang',
                'category' => 'Keselamatan',
                'description' => 'Deskripsi.',
                'requirements' => 'Persyaratan.',
                'duration_days' => 3,
                'quota' => 20,
                'is_published' => '1',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.jadwal-kapal.store'), [
                'maritime_course_id' => $course->id,
                'ship_name' => 'Dilarang',
                'departure_port' => 'Dilarang',
                'start_date' => '2027-06-01',
                'end_date' => '2027-06-03',
                'status' => 'dijadwalkan',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.pelatihan-bahari.update', $course), ['title' => 'Dilarang'])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.pelatihan-bahari.destroy', $course))
            ->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.jadwal-kapal.update', $schedule), ['ship_name' => 'Dilarang'])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.jadwal-kapal.destroy', $schedule))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.pengaturan.update'), [
                'rector_name' => 'Dilarang',
                'sambutan' => 'Dilarang',
                'visi' => 'Dilarang',
                'misi' => 'Dilarang',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Dilarang',
                'email' => 'dilarang@umsk.ac.id',
                'password' => 'rahasia-dilarang',
                'password_confirmation' => 'rahasia-dilarang',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.users.update', $editor), [
                'name' => 'Dilarang',
                'email' => 'dilarang@umsk.ac.id',
                'role' => User::ROLE_EDITOR,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.users.destroy', $editor))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('akun pengguna')
            ->assertDontSee('pengaturan konten')
            ->assertDontSee('Tambah Pelatihan Bahari')
            ->assertDontSee(route('admin.pelatihan-bahari.index'), false)
            ->assertDontSee(route('admin.jadwal-kapal.index'), false)
            ->assertDontSee(route('admin.program-studi.index'), false)
            ->assertDontSee(route('admin.fasilitas.index'), false)
            ->assertDontSee(route('admin.pengaturan.index'), false)
            ->assertDontSee(route('admin.users.index'), false)
            ->assertSee('Aksi Cepat')
            ->assertSee(route('admin.berita.index'), false)
            ->assertSee(route('admin.pengumuman.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.pelatihan-bahari.index'))->assertOk();
        $this->actingAs($admin)
            ->get(route('admin.jadwal-kapal.index'))->assertOk();
        $this->actingAs($admin)
            ->get(route('admin.program-studi.index'))->assertOk();
        $this->actingAs($admin)
            ->get(route('admin.fasilitas.index'))->assertOk();
        $this->actingAs($admin)
            ->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)
            ->get(route('admin.pengaturan.index'))->assertOk();
    }

    public function test_editor_ditolak_pada_seluruh_crud_program_studi_dan_fasilitas(): void
    {
        $editor = $this->editor();
        $program = StudyProgram::create([
            'name' => 'Nautika',
            'slug' => 'nautika',
            'degree' => 'D4',
            'description' => 'Deskripsi.',
        ]);
        $facility = Facility::create([
            'name' => 'Simulator',
            'slug' => 'simulator',
            'description' => 'Deskripsi.',
        ]);

        foreach ([
            route('admin.program-studi.index'),
            route('admin.program-studi.create'),
            route('admin.program-studi.edit', $program),
            route('admin.fasilitas.index'),
            route('admin.fasilitas.create'),
            route('admin.fasilitas.edit', $facility),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.program-studi.store'), [
                'name' => 'Dilarang',
                'degree' => 'D3',
                'description' => 'Deskripsi.',
            ])
            ->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.program-studi.update', $program), ['name' => 'Dilarang'])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.program-studi.destroy', $program))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.fasilitas.store'), [
                'name' => 'Dilarang',
                'description' => 'Deskripsi.',
            ])
            ->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.fasilitas.update', $facility), ['name' => 'Dilarang'])
            ->assertForbidden();
        $this->actingAs($editor)
            ->delete(route('admin.fasilitas.destroy', $facility))
            ->assertForbidden();

        $this->assertDatabaseCount('study_programs', 1);
        $this->assertDatabaseCount('facilities', 1);
    }
}
