<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rector = PortalDummyData::rector();
        $vision = PortalDummyData::vision();
        $missions = PortalDummyData::missions();
        $studyPrograms = array_slice(PortalDummyData::studyPrograms(), 0, 4);
        $maritimeCourses = array_slice(PortalDummyData::maritimeCourses(), 0, 3);
        $allNews = PortalDummyData::news();
        $featuredNews = $allNews[0];
        $secondaryNews = array_slice($allNews, 1, 2);
        $announcements = array_slice(PortalDummyData::announcements(), 0, 4);
        $facilities = array_slice(PortalDummyData::facilities(), 0, 3);

        return view('beranda', compact(
            'rector',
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
}
