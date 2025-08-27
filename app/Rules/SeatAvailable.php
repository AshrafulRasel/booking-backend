<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class SeatAvailable implements ValidationRule
{
    protected $scheduleId;


    public function __construct($scheduleId)
    {
        $this->scheduleId = $scheduleId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isBooked = DB::table('booking_seats')
            ->join('bookings', 'booking_seats.booking_id', '=', 'bookings.id')
            ->where('booking_seats.seat_id', $value)
            ->where('bookings.schedule_id', $this->scheduleId)
            ->exists();

        if ($isBooked) {
            $fail("The seat ID {$value} is already booked for this schedule.");
        }
    }
}
