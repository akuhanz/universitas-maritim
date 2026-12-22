<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ShipScheduleRequest;
use App\Models\MaritimeCourse;
use App\Models\ShipSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ShipScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $statuses = ShipSchedule::STATUSES;

        if (! array_key_exists($status, $statuses)) {
            $status = '';
        }

        $schedules = ShipSchedule::with('maritimeCourse')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('ship_name', 'like', '%'.$search.'%')
                        ->orWhere('departure_port', 'like', '%'.$search.'%')
                        ->orWhereHas('maritimeCourse', fn ($query) => $query->where('title', 'like', '%'.$search.'%'));
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.ship-schedules.index', compact('schedules', 'statuses', 'search', 'status'));
    }

    public function create(): View
    {
        $schedule = null;
        $statuses = ShipSchedule::STATUSES;
        $courses = $this->publishedCourses();

        return view('admin.ship-schedules.form', compact('schedule', 'statuses', 'courses'));
    }

    public function store(ShipScheduleRequest $request): RedirectResponse
    {
        ShipSchedule::create($request->validated());

        return redirect()->route('admin.jadwal-kapal.index')
            ->with('status', 'Jadwal kapal latih berhasil ditambahkan.');
    }

    public function edit(ShipSchedule $shipSchedule): View
    {
        $schedule = $shipSchedule;
        $statuses = ShipSchedule::STATUSES;
        $courses = $this->publishedCourses($schedule);

        return view('admin.ship-schedules.form', compact('schedule', 'statuses', 'courses'));
    }

    public function update(ShipScheduleRequest $request, ShipSchedule $shipSchedule): RedirectResponse
    {
        $shipSchedule->update($request->validated());

        return redirect()->route('admin.jadwal-kapal.index')
            ->with('status', 'Jadwal kapal latih berhasil diperbarui.');
    }

    public function destroy(ShipSchedule $shipSchedule): RedirectResponse
    {
        $shipSchedule->delete();

        return redirect()->route('admin.jadwal-kapal.index')
            ->with('status', 'Jadwal kapal latih berhasil dihapus.');
    }

    private function publishedCourses(?ShipSchedule $schedule = null): Collection
    {
        $courses = MaritimeCourse::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->get(['id', 'title']);

        if ($schedule !== null && ! $courses->contains('id', $schedule->maritime_course_id)) {
            $legacy = $schedule->maritimeCourse;

            if ($legacy !== null) {
                $courses->push($legacy);
            }
        }

        return $courses->sortBy('title')->values();
    }
}
