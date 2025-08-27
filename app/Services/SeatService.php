<?php

namespace App\Services;

use App\Models\Seat;
use App\Models\BookingSeat;
use App\Models\Schedule;

class SeatService
{
    protected Schedule $schedule;
    protected int $busId;

    public function __construct(Schedule $schedule)
    {
        $this->schedule   = $schedule;
        $this->busId      = $schedule->bus_id;
    }

    /**
     * Main method: returns seats with booking status.
     */
    public function getSeatsWithBookingStatus()
    {
        $bookingIds    = $this->getBookingIds();
        $bookedSeatIds = $this->getBookedSeatIds($bookingIds);

        return $this->mapSeatsWithBookingStatus($bookedSeatIds);
    }

    /**
     * Get booking IDs for this schedule.
     */
    protected function getBookingIds(): array
    {
        return $this->schedule->bookings()->pluck('id')->toArray();
    }

    /**
     * Get booked seat IDs for given booking IDs.
     */
    protected function getBookedSeatIds(array $bookingIds): array
    {
        return BookingSeat::whereIn('booking_id', $bookingIds)
            ->pluck('seat_id')
            ->toArray();
    }

    /**
     * Map seats with booking status.
     */
    protected function mapSeatsWithBookingStatus(array $bookedSeatIds)
    {
        return Seat::where('bus_id', $this->busId)->get()->map(function ($seat) use ($bookedSeatIds) {
            return [
                'seat_id'     => $seat->id,
                'seat_number' => $seat->seat_number,
                'is_booked'   => in_array($seat->id, $bookedSeatIds),
            ];
        });
    }


}
