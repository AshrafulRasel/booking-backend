<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Services\SeatService;
use App\Services\TripStopService;

class ScheduleController extends Controller
{
    
    public function seats(Schedule $schedule)
    {
        $seatService = new SeatService($schedule);
        $tripStopService = new TripStopService();

        return response()->json([
            'seats' => $seatService->getSeatsWithBookingStatus(),
            'boarding_points' => $tripStopService->getStopsByType($schedule->id, 'boarding'),
            'dropping_points' => $tripStopService->getStopsByType($schedule->id, 'dropping'),
        ]);

    }

}
