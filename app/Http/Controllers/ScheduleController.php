<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function seats(Schedule $schedule)
    {
        $busId = $schedule->bus_id;

        $bookingIds = $schedule->bookings()->pluck('id')->toArray();

        $bookedSeatIds = \App\Models\BookingSeat::whereIn('booking_id', $bookingIds)
            ->pluck('seat_id')
            ->toArray();

        $seats = Seat::where('bus_id', $busId)->get()->map(function ($seat) use ($bookedSeatIds) {
            return [
                'seat_id' => $seat->id,
                'seat_number' => $seat->seat_number,
                'is_booked' => in_array($seat->id, $bookedSeatIds),
            ];
        });

        return response()->json($seats);
    }

    


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        //
    }
}
