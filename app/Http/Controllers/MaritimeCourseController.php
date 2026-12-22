<?php

namespace App\Http\Controllers;

use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = (string) $request->query('kategori', '');
        $categories = MaritimeCourse::where('is_published', true)
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->mapWithKeys(fn (string $category): array => [$category => $category])
            ->prepend('Semua Kategori', '')
            ->all();

        if (! array_key_exists($activeCategory, $categories)) {
            $activeCategory = '';
        }

        $courses = MaritimeCourse::where('is_published', true)
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('pelatihan-bahari.index', compact('courses', 'categories', 'activeCategory'));
    }

    public function show(string $slug): View
    {
        $course = MaritimeCourse::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedSchedules = $course->shipSchedules()->orderBy('start_date')->orderBy('id')->get();

        return view('pelatihan-bahari.show', compact('course', 'relatedSchedules'));
    }
}
