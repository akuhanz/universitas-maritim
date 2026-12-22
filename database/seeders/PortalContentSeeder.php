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
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::firstWhere('role', 'editor') ?? User::query()->first();

        foreach (PortalDummyData::news() as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $editor?->id,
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
                    'user_id' => $editor?->id,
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

            $schedule = ShipSchedule::query()
                ->where('maritime_course_id', $courseId)
                ->where('ship_name', $item['ship_name'])
                ->whereDate('start_date', $item['start_date'])
                ->first() ?? new ShipSchedule([
                    'maritime_course_id' => $courseId,
                    'ship_name' => $item['ship_name'],
                    'start_date' => $item['start_date'],
                ]);

            $schedule->fill([
                'departure_port' => $item['departure_port'],
                'end_date' => $item['end_date'],
                'status' => $item['status'],
            ])->save();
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

        $normalized = str_replace(array_keys($months), array_values($months), $label);
        $normalized = preg_replace('/\s+/', '-', trim($normalized));
        $timestamp = strtotime($normalized);

        return $timestamp ? date('Y-m-d', $timestamp) : null;
    }
}
