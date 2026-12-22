<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $all = PortalDummyData::facilities();
        $categories = [
            '' => 'Semua Fasilitas',
            'Simulator & Lab' => 'Simulator & Lab',
            'Keselamatan & Kolam' => 'Keselamatan & Kolam',
            'Armada & Dermaga' => 'Armada & Dermaga',
        ];

        $activeCategory = $request->query('kategori', '');
        if (! array_key_exists($activeCategory, $categories)) {
            $activeCategory = '';
        }

        $facilities = $activeCategory === ''
            ? $all
            : array_values(array_filter($all, fn (array $item) => $item['category'] === $activeCategory));

        return view('fasilitas.index', compact('facilities', 'categories', 'activeCategory'));
    }

    public function show(string $slug): View
    {
        $facility = PortalDummyData::findBySlug(PortalDummyData::facilities(), $slug);

        abort_if($facility === null, 404);

        $relatedProgram = isset($facility['related_program_slug'])
            ? PortalDummyData::findBySlug(PortalDummyData::studyPrograms(), $facility['related_program_slug'])
            : null;

        $relatedCourse = isset($facility['related_course_slug'])
            ? PortalDummyData::findBySlug(PortalDummyData::maritimeCourses(), $facility['related_course_slug'])
            : null;

        return view('fasilitas.show', compact('facility', 'relatedProgram', 'relatedCourse'));
    }
}
