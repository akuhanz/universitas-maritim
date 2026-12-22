<?php

namespace App\Http\Controllers;

use App\Models\ShipSchedule;
use App\Support\PortalFormat;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShipScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $months = ShipSchedule::query()
            ->select('start_date')
            ->distinct()
            ->orderBy('start_date')
            ->pluck('start_date')
            ->map(fn ($date) => is_string($date) ? substr($date, 0, 7) : $date->format('Y-m'))
            ->unique()
            ->mapWithKeys(fn (string $value): array => [$value => PortalFormat::bulan($value)])
            ->all();

        $statuses = ShipSchedule::STATUSES;

        $activeMonth = (string) $request->query('bulan', '');
        if (! array_key_exists($activeMonth, $months)) {
            $activeMonth = '';
        }

        $activeStatus = (string) $request->query('status', '');
        if (! array_key_exists($activeStatus, $statuses)) {
            $activeStatus = '';
        }

        $schedules = ShipSchedule::with('maritimeCourse')
            ->when($activeMonth !== '', function ($query) use ($activeMonth): void {
                $start = Carbon::createFromFormat('Y-m-d', $activeMonth.'-01')->startOfDay();
                $query->where('start_date', '>=', $start->toDateString())
                    ->where('start_date', '<', $start->copy()->addMonth()->toDateString());
            })
            ->when($activeStatus !== '', fn ($query) => $query->where('status', $activeStatus))
            ->orderBy('start_date')
            ->orderBy('id')
            ->get();

        $activeShipsCount = ShipSchedule::query()->select('ship_name')->distinct()->count('ship_name');

        return view('jadwal-kapal.index', compact(
            'schedules',
            'months',
            'statuses',
            'activeMonth',
            'activeStatus',
            'activeShipsCount',
        ));
    }
}
