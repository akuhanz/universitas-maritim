<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaritimeCourseRequest;
use App\Models\MaritimeCourse;
use App\Support\PortalMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $categories = MaritimeCourse::query()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        if ($category !== '' && ! in_array($category, $categories, true)) {
            $category = '';
        }

        $courses = MaritimeCourse::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('category', 'like', '%'.$search.'%');
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.maritime-courses.index', compact('courses', 'categories', 'search', 'category'));
    }

    public function create(): View
    {
        $course = null;
        $categories = $this->categorySuggestions();

        return view('admin.maritime-courses.form', compact('course', 'categories'));
    }

    public function store(MaritimeCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'));
        }

        MaritimeCourse::create($data);

        return redirect()->route('admin.pelatihan-bahari.index')
            ->with('status', 'Pelatihan bahari berhasil ditambahkan.');
    }

    public function edit(MaritimeCourse $maritimeCourse): View
    {
        $course = $maritimeCourse;
        $categories = $this->categorySuggestions();

        return view('admin.maritime-courses.form', compact('course', 'categories'));
    }

    public function update(MaritimeCourseRequest $request, MaritimeCourse $maritimeCourse): RedirectResponse
    {
        $data = $request->validated();
        $oldImage = $maritimeCourse->image;

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'));
        }

        $maritimeCourse->update($data);

        if (isset($data['image'])) {
            PortalMedia::delete($oldImage);
        }

        return redirect()->route('admin.pelatihan-bahari.index')
            ->with('status', 'Pelatihan bahari berhasil diperbarui.');
    }

    public function destroy(MaritimeCourse $maritimeCourse): RedirectResponse
    {
        if ($maritimeCourse->shipSchedules()->exists()) {
            return redirect()->back()
                ->with('error', 'Pelatihan tidak dapat dihapus karena masih memiliki jadwal kapal latih.');
        }

        $image = $maritimeCourse->image;
        $maritimeCourse->delete();
        PortalMedia::delete($image);

        return redirect()->route('admin.pelatihan-bahari.index')
            ->with('status', 'Pelatihan bahari berhasil dihapus.');
    }

    private function categorySuggestions(): array
    {
        $stored = MaritimeCourse::query()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        return array_values(array_unique(array_merge(
            ['Keselamatan', 'Navigasi', 'Permesinan', 'Kepatuhan'],
            $stored
        )));
    }
}
