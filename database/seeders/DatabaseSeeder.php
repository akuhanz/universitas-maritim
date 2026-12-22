<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminPassword = env('ADMIN_PASSWORD');
        $editorPassword = env('EDITOR_PASSWORD');

        if (blank($adminPassword) || blank($editorPassword)) {
            throw new RuntimeException('Isi ADMIN_PASSWORD dan EDITOR_PASSWORD di file .env sebelum menjalankan seeder.');
        }

        User::updateOrCreate(
            ['email' => 'admin@umsk.ac.id'],
            [
                'name' => 'Administrator UMSK',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@umsk.ac.id'],
            [
                'name' => 'Editor UMSK',
                'password' => Hash::make($editorPassword),
                'role' => 'editor',
            ]
        );

        $this->call(PortalContentSeeder::class);
    }
}
