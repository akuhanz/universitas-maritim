<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $all = PortalDummyData::announcements();
        $announcements = PortalDummyData::paginate($all, 6);
        $totalActive = count($all);

        return view('pengumuman.index', compact('announcements', 'totalActive'));
    }

    public function show(string $slug): View
    {
        $announcement = PortalDummyData::findBySlug(PortalDummyData::announcements(), $slug);

        abort_if($announcement === null, 404);

        return view('pengumuman.show', compact('announcement'));
    }
}
