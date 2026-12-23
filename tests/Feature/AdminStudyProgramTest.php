<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\PortalContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStudyProgramTest extends TestCase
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

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Teknologi Rekayasa Permesinan Kapal',
            'degree' => 'D4',
            'description' => 'Program studi vokasi untuk permesinan dan sistem propulsi kapal.',
        ], $overrides);
    }

    public function test_admin_dapat_mengelola_crud_program_studi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee(route('admin.program-studi.index'), false)
            ->assertSee(route('admin.program-studi.create'), false);

        $this->actingAs($admin)->get(route('admin.program-studi.index'))->assertOk()
            ->assertSee('Daftar Program Studi');

        $this->actingAs($admin)->get(route('admin.program-studi.create'))->assertOk()
            ->assertSee('Tambah Program Studi Baru');

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData())
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil ditambahkan.');

        $program = StudyProgram::firstOrFail();
        $this->assertSame('teknologi-rekayasa-permesinan-kapal', $program->slug);

        $this->actingAs($admin)
            ->put(route('admin.program-studi.update', $program), $this->validData([
                'name' => 'Permesinan Kapal Modern',
                'degree' => 'S1',
            ]))
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil diperbarui.');

        $program->refresh();
        $this->assertSame('Permesinan Kapal Modern', $program->name);
        $this->assertSame('S1', $program->degree);
        $this->assertSame('teknologi-rekayasa-permesinan-kapal', $program->slug);

        $this->actingAs($admin)
            ->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi.index'))
            ->assertSessionHas('status', 'Program studi berhasil dihapus.');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_slug_unik_otomatis_dan_pencarian_paginasi(): void
    {
        $admin = $this->admin();
        $this->seed(PortalContentSeeder::class);

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData(['name' => 'Nautika']));
        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData(['name' => 'Nautika', 'degree' => 'D3']));

        $this->assertDatabaseHas('study_programs', ['name' => 'Nautika', 'slug' => 'nautika']);
        $this->assertDatabaseHas('study_programs', ['name' => 'Nautika', 'slug' => 'nautika-2']);

        $this->actingAs($admin)
            ->get(route('admin.program-studi.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 8 program studi')
            ->assertSee('Halaman 1 dari 2');

        $this->actingAs($admin)
            ->get(route('admin.program-studi.index', ['q' => 'Nautika']))
            ->assertOk()
            ->assertSee('Menampilkan 1–3 dari 3 program studi')
            ->assertSee('nautika-2');

        $this->actingAs($admin)
            ->get(route('admin.program-studi.index', ['jenjang' => 'D3']))
            ->assertOk()
            ->assertSee('Menampilkan 1–3 dari 3 program studi')
            ->assertSee('Teknika Pelayaran Niaga');
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData(['name' => str_repeat('a', 151)]))
            ->assertSessionHasErrors(['name']);

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData(['degree' => 'S2']))
            ->assertSessionHasErrors(['degree']);

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), $this->validData(['description' => '']))
            ->assertSessionHasErrors(['description']);

        $this->assertDatabaseCount('study_programs', 0);
    }
}
