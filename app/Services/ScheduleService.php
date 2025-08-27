<?php

namespace App\Services;

use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ScheduleService
{
    protected $perPage = 10;

    public function getSchedules(Request $request)
    {
        $cacheKey = $this->getCacheKey($request);

        $schedules = Cache::remember($cacheKey, 300, function () use ($request) {
            $query = Schedule::with(['bus', 'path']);
            $query = $this->applyFilters($query, $request);
            return $query->orderBy('departure_time')->paginate($this->perPage);
        });

        return $this->formatSchedules($schedules);
    }

    /**
     * Generate cache key based on request
     */
    protected function getCacheKey(Request $request)
    {
        $page = $request->input('page', 1);

        return 'schedules:' . md5(json_encode([
            'origin'      => $request->origin ?? '',
            'destination' => $request->destination ?? '',
            'date'        => $request->date ?? '',
            'max_price'   => $request->max_price ?? '',
            'page'        => $page,
        ]));
    }

    /**
     * Apply filters to the query
     */
    protected function applyFilters($query, Request $request)
    {
        if ($request->filled('origin')) {
            $query->whereHas('path', fn($q) => $q->where('origin', 'like', '%' . $request->origin . '%'));
        }

        if ($request->filled('destination')) {
            $query->whereHas('path', fn($q) => $q->where('destination', 'like', '%' . $request->destination . '%'));
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return $query;
    }

    /**
     * Format schedules for response
     */
    protected function formatSchedules($schedules)
    {
        $formatted = $schedules->through(fn($schedule) => [
            'origin'          => $schedule->path->origin,
            'destination'     => $schedule->path->destination,
            'schedule_id'     => $schedule->id,
            'bus_name'        => $schedule->bus->name,
            'registration_no' => $schedule->bus->registration_no,
            'path'            => $schedule->path->origin . ' → ' . $schedule->path->destination,
            'departure_time'  => Carbon::parse($schedule->departure_time)->format('g:i A, j M'),
            'arrival_time'    => Carbon::parse($schedule->arrival_time)->format('g:i A, j M'),  
            'duration'        => $this->formatDuration(
                            Carbon::parse($schedule->departure_time), 
                            Carbon::parse($schedule->arrival_time)
                         ),
            'price'           => $schedule->price,
            'available_seats' => $this->getAvailableSeats($schedule)
        ]);




        return [
            'data' => $formatted,
            'current_page' => $schedules->currentPage(),
            'last_page'    => $schedules->lastPage(),
            'per_page'     => $schedules->perPage(),
            'total'        => $schedules->total(),
        ];
    }

    /**
     * Calculate available seats for a schedule
     */
    protected function getAvailableSeats($schedule)
    {
        $totalSeats = $schedule->bus->total_seats;

        $bookedSeatsCount = \App\Models\BookingSeat::whereIn('booking_id', function($q) use ($schedule) {
            $q->select('id')
            ->from('bookings')
            ->where('schedule_id', $schedule->id);
        })->count();

        return $totalSeats - $bookedSeatsCount;
    }

    protected function formatDuration($start, $end)
    {
        $diff = $start->diff($end);

        $hours = $diff->h + ($diff->days * 24); // include full days
        $minutes = $diff->i;

        return "{$hours}h {$minutes}m";
    }

}
