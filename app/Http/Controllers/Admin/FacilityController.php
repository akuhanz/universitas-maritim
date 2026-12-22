<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\PortalMedia;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        $facility = null;

        return view('admin.facilities.form', compact('facility'));
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'), PortalMedia::FACILITY_PREFIX);
        }

        Facility::create($data);

        return redirect()->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $oldImage = $facility->image;

        if ($request->hasFile('image')) {
            $data['image'] = PortalMedia::storeImage($request->file('image'), PortalMedia::FACILITY_PREFIX);
        }

        $facility->update($data);

        if (isset($data['image'])) {
            PortalMedia::delete($oldImage);
        }

        return redirect()->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $image = $facility->image;
        $facility->delete();
        PortalMedia::delete($image);

        return redirect()->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
