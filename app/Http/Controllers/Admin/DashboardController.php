<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\MaritimeCourse;
use App\Models\News;
use App\Models\Setting;
use App\Models\ShipSchedule;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $counts = [
            'maritime_courses' => MaritimeCourse::count(),
            'ship_schedules' => ShipSchedule::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        $summary = [
            'published_courses' => MaritimeCourse::where('is_published', true)->count(),
            'ongoing_schedules' => ShipSchedule::where('status', 'berlangsung')->count(),
            'news_this_month' => News::whereYear('published_at', now()->year)
                ->whereMonth('published_at', now()->month)
                ->count(),
            'announcements_this_month' => Announcement::whereYear('published_at', now()->year)
                ->whereMonth('published_at', now()->month)
                ->count(),
            'degrees' => StudyProgram::query()->distinct()->orderBy('degree')->pluck('degree')->implode(', '),
            'users' => User::count(),
            'settings' => Setting::count(),
        ];

        $recentCourses = MaritimeCourse::where('is_published', true)
            ->orderBy('id')
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact('counts', 'summary', 'recentCourses'));
    }
}
