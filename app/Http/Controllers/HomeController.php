<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whereIn('key', ['rector_name', 'rector_photo', 'sambutan', 'visi', 'misi'])
            ->pluck('value', 'key');

        $rectorName = $settings->get('rector_name', 'Rektor Universitas Maritim Samudra Khatulistiwa');
        $rectorPhoto = $settings->get('rector_photo');
        $sambutan = $this->paragraphs($settings->get('sambutan'));
        $vision = $settings->get('visi');
        $missions = array_values(array_filter(array_map(
            'trim',
            explode("\n", (string) $settings->get('misi'))
        )));

        $studyPrograms = StudyProgram::orderBy('id')->limit(4)->get();
        $maritimeCourses = MaritimeCourse::where('is_published', true)->orderBy('id')->limit(3)->get();

        $allNews = News::orderByDesc('published_at')->orderByDesc('id')->get();
        $featuredNews = $allNews->first();
        $secondaryNews = $allNews->slice(1, 2);

        $announcements = Announcement::orderByDesc('published_at')->orderByDesc('id')->limit(4)->get();
        $facilities = Facility::orderBy('id')->limit(3)->get();

        return view('beranda', compact(
            'rectorName',
            'rectorPhoto',
            'sambutan',
            'vision',
            'missions',
            'studyPrograms',
            'maritimeCourses',
            'featuredNews',
            'secondaryNews',
            'announcements',
            'facilities',
        ));
    }

    private function paragraphs(?string $value): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\n\s*\n/', (string) $value) ?: []
        )));
    }
}
