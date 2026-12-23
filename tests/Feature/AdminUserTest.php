<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserTest extends TestCase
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
            'name' => 'Kontroler Baru',
            'email' => 'kontroler@umsk.ac.id',
            'password' => 'kata-sandi-baru',
            'password_confirmation' => 'kata-sandi-baru',
            'role' => User::ROLE_EDITOR,
        ], $overrides);
    }

    public function test_admin_dapat_membuat_mengubah_dan_melihat_pengguna(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.users.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna');

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Tambah Pengguna Baru');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData())
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil ditambahkan.');

        $user = User::firstWhere('email', 'kontroler@umsk.ac.id');
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('kata-sandi-baru', $user->password));
        $this->assertSame(User::ROLE_EDITOR, $user->role);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), $this->validData([
                'name' => 'Kontroler Utama',
                'email' => 'utama@umsk.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => '',
                'password_confirmation' => '',
            ]))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Kontroler Utama', $user->name);
        $this->assertSame('utama@umsk.ac.id', $user->email);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertTrue(Hash::check('kata-sandi-baru', $user->password));
    }

    public function test_pencarian_dan_paginasi_pengguna(): void
    {
        $this->admin();
        $this->editor();
        User::factory()->count(4)->create();

        $this->actingAs(User::firstWhere('role', User::ROLE_ADMIN))
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1–5 dari 6 pengguna')
            ->assertSee('Halaman 1 dari 2');

        $this->actingAs(User::firstWhere('role', User::ROLE_ADMIN))
            ->get(route('admin.users.index', ['q' => 'editor@umsk']))
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 pengguna')
            ->assertSee('Editor Portal');

        $this->actingAs(User::firstWhere('role', User::ROLE_ADMIN))
            ->get(route('admin.users.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 6–6 dari 6 pengguna');
    }

    public function test_validasi_menolak_input_tidak_sesuai_prd(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['password' => '']))
            ->assertSessionHasErrors(['password']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['password' => 'pendek']))
            ->assertSessionHasErrors(['password']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['password_confirmation' => 'berbeda']))
            ->assertSessionHasErrors(['password']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['email' => 'bukan-email']))
            ->assertSessionHasErrors(['email']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['role' => 'superuser']))
            ->assertSessionHasErrors(['role']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_email_tidak_boleh_duplikat(): void
    {
        $admin = $this->admin();
        $this->editor();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), $this->validData(['email' => 'editor@umsk.ac.id']))
            ->assertSessionHasErrors(['email']);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect()
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_tidak_bisa_menurunkan_role_akunnya_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => 'Capt. Budi Santoso',
                'email' => 'admin@umsk.ac.id',
                'role' => User::ROLE_EDITOR,
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertRedirect()
            ->assertSessionHas('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');

        $admin->refresh();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
    }

    public function test_pengguna_dengan_berita_atau_pengumuman_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        $editor = $this->editor();

        News::create([
            'user_id' => $editor->id,
            'title' => 'Berita Milik Editor',
            'content' => 'Isi berita.',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect()
            ->assertSessionHas('error', 'Pengguna tidak dapat dihapus karena masih memiliki berita atau pengumuman.');

        $this->assertDatabaseHas('users', ['id' => $editor->id]);

        $editor->news()->delete();

        Announcement::create([
            'user_id' => $editor->id,
            'title' => 'Pengumuman Milik Editor',
            'content' => 'Isi pengumuman.',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect()
            ->assertSessionHas('error', 'Pengguna tidak dapat dihapus karena masih memiliki berita atau pengumuman.');

        $this->assertDatabaseHas('users', ['id' => $editor->id]);

        $editor->announcements()->delete();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Pengguna berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_editor_ditolak_pada_seluruh_crud_pengguna(): void
    {
        $admin = $this->admin();
        $editor = $this->editor();

        foreach ([
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.users.edit', $editor),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.users.store'), $this->validData())
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.users.update', $editor), $this->validData())
            ->assertForbidden();

        $this->actingAs($editor)
            ->delete(route('admin.users.destroy', $editor))
            ->assertForbidden();

        $this->assertDatabaseCount('users', 2);
    }

    public function test_pengunjung_diarahkan_ke_login(): void
    {
        $target = $this->editor();

        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
        $this->post(route('admin.users.store'), $this->validData())->assertRedirect(route('login'));
        $this->get(route('admin.users.edit', $target))->assertRedirect(route('login'));
        $this->put(route('admin.users.update', $target), $this->validData())->assertRedirect(route('login'));
        $this->delete(route('admin.users.destroy', $target))->assertRedirect(route('login'));

        $this->assertDatabaseCount('users', 1);
    }
}
