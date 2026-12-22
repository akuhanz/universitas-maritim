<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::orderBy('id')->get();

        return view('fasilitas.index', compact('facilities'));
    }

    public function show(string $slug): View
    {
        $facility = Facility::where('slug', $slug)->firstOrFail();

        return view('fasilitas.show', compact('facility'));
    }
}
