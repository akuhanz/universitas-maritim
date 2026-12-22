<?php

namespace App\Http\Controllers;

use App\Support\PortalDummyData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShipScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $all = PortalDummyData::shipSchedules();
        $months = PortalDummyData::scheduleMonths();
        $statuses = PortalDummyData::scheduleStatuses();

        $activeMonth = $request->query('bulan', '');
        if (! array_key_exists($activeMonth, $months)) {
            $activeMonth = '';
        }

        $activeStatus = $request->query('status', '');
        if (! array_key_exists($activeStatus, $statuses)) {
            $activeStatus = '';
        }

        $schedules = array_values(array_filter($all, function (array $schedule) use ($activeMonth, $activeStatus) {
            if ($activeMonth !== '' && $schedule['month'] !== $activeMonth) {
                return false;
            }
            if ($activeStatus !== '' && $schedule['status'] !== $activeStatus) {
                return false;
            }

            return true;
        }));

        $activeShipsCount = count(array_unique(array_column($all, 'ship_name')));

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
