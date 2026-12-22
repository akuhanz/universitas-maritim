<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $all = PortalDummyData::maritimeCourses();
        $categories = [
            '' => 'Semua Kategori',
            'Keselamatan Laut' => 'Keselamatan Laut',
            'Navigasi Elektronik' => 'Navigasi Elektronik',
            'Kepelautan Medis' => 'Kepelautan Medis',
            'Teknik & Mesin' => 'Teknik & Mesin',
        ];

        $activeCategory = $request->query('kategori', '');
        if (! array_key_exists($activeCategory, $categories)) {
            $activeCategory = '';
        }

        $filtered = $activeCategory === ''
            ? $all
            : array_values(array_filter($all, fn (array $item) => $item['category'] === $activeCategory));

        $courses = PortalDummyData::paginate($filtered, 6);

        return view('pelatihan-bahari.index', compact('courses', 'categories', 'activeCategory'));
    }

    public function show(string $slug): View
    {
        $course = PortalDummyData::findBySlug(PortalDummyData::maritimeCourses(), $slug);

        abort_if($course === null, 404);

        $relatedSchedules = array_values(array_filter(
            PortalDummyData::shipSchedules(),
            fn (array $schedule) => $schedule['maritime_course_slug'] === $slug
        ));

        return view('pelatihan-bahari.show', compact('course', 'relatedSchedules'));
    }
}
