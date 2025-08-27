<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Schedule::with(['bus', 'path']);

        if ($request->has('origin')) {
            $query->whereHas('path', function ($q) use ($request) {
                $q->where('origin', 'like', '%' . $request->origin . '%');
            });
        }

        if ($request->has('destination')) {
            $query->whereHas('path', function ($q) use ($request) {
                $q->where('destination', 'like', '%' . $request->destination . '%');
            });
        }

        if ($request->has('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $schedules = $query->orderBy('departure_time')->get();

        return response()->json($schedules->map(function ($schedule) {
            return [
                'schedule_id' => $schedule->id,
                'bus_name' => $schedule->bus->name,
                'registration_no' => $schedule->bus->registration_no,
                'path' => $schedule->path->origin . ' → ' . $schedule->path->destination,
                'departure_time' => Carbon::parse($schedule->departure_time)->format('g.i A, jS F Y'),
                'arrival_time' => Carbon::parse($schedule->arrival_time)->format('g.i A, jS F Y'),
                'price' => $schedule->price,
            ];
        }));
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
    public function show(Bus $bus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bus $bus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bus $bus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bus $bus)
    {
        //
    }
}
