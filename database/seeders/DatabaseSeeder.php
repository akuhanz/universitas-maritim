<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\News;
use App\Models\Setting;
use App\Models\ShipSchedule;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\PortalDummyData;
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

        $admin = User::updateOrCreate(
            ['email' => 'admin@umsk.ac.id'],
            [
                'name' => 'Administrator UMSK',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@umsk.ac.id'],
            [
                'name' => 'Editor UMSK',
                'password' => Hash::make($editorPassword),
                'role' => 'editor',
            ]
        );

        foreach (PortalDummyData::news() as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $editor->id,
                    'title' => $item['title'],
                    'content' => implode("\n\n", array_merge([$item['excerpt']], $item['paragraphs'], [$item['quote']])),
                    'image' => $item['image'] ?? null,
                    'published_at' => $this->parseDate($item['published_at']),
                ]
            );
        }

        foreach (PortalDummyData::announcements() as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $editor->id,
                    'title' => $item['title'],
                    'content' => implode("\n\n", array_merge([$item['summary']], $item['paragraphs'])),
                    'published_at' => $this->parseDate($item['published_at']),
                ]
            );
        }

        foreach (PortalDummyData::studyPrograms() as $item) {
            StudyProgram::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'description' => $item['description'],
                ]
            );
        }

        foreach (PortalDummyData::facilities() as $item) {
            Facility::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $item['image'] ?? null,
                ]
            );
        }

        $coursesBySlug = [];

        foreach (PortalDummyData::maritimeCourses() as $item) {
            $course = MaritimeCourse::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'requirements' => is_array($item['requirements'])
                        ? implode("\n", $item['requirements'])
                        : $item['requirements'],
                    'duration_days' => $item['duration_days'],
                    'quota' => $item['quota'],
                    'image' => $item['image'] ?? null,
                    'is_published' => $item['is_published'] ?? true,
                ]
            );

            $coursesBySlug[$item['slug']] = $course->id;
        }

        foreach (PortalDummyData::shipSchedules() as $item) {
            $courseId = $coursesBySlug[$item['maritime_course_slug']] ?? null;

            if ($courseId === null) {
                continue;
            }

            ShipSchedule::updateOrCreate(
                [
                    'maritime_course_id' => $courseId,
                    'ship_name' => $item['ship_name'],
                    'start_date' => $item['start_date'],
                ],
                [
                    'departure_port' => $item['departure_port'],
                    'end_date' => $item['end_date'],
                    'status' => $item['status'],
                ]
            );
        }

        $rector = PortalDummyData::rector();

        $settings = [
            'rector_name' => $rector['name'],
            'rector_photo' => $rector['image'],
            'sambutan' => implode("\n\n", array_merge([$rector['headline']], $rector['paragraphs'])),
            'visi' => PortalDummyData::vision(),
            'misi' => implode("\n", array_map(
                fn (array $mission): string => $mission['title'].': '.$mission['description'],
                PortalDummyData::missions()
            )),
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function parseDate(string $label): ?string
    {
        $months = [
            'Januari' => '01', 'Februari' => '02', 'Maret' => '03',
            'April' => '04', 'Mei' => '05', 'Juni' => '06',
            'Juli' => '07', 'Agustus' => '08', 'September' => '09',
            'Oktober' => '10', 'November' => '11', 'Desember' => '12',
        ];

        $label = str_replace(array_keys($months), array_values($months), $label);

        return strtotime($label) ? date('Y-m-d', strtotime($label)) : null;
    }
}
