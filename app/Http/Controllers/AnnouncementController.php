<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::orderByDesc('published_at')->orderByDesc('id')->paginate(6);
        $totalActive = Announcement::count();

        return view('pengumuman.index', compact('announcements', 'totalActive'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::where('slug', $slug)->firstOrFail();

        return view('pengumuman.show', compact('announcement'));
    }
}
