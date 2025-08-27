<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(array $data): Booking
    {
        return DB::transaction(function () use ($data) {
            $booking = $this->storeBooking($data);
            $this->storeBookingSeats($booking->id, $data['seats']);
            $this->storePayment($booking->id, $data['payment']);
            return $booking;
        });
    }

    protected function storeBooking(array $data): Booking
    {
        return Booking::create([
            'user_id'      => $data['user_id'],
            'schedule_id'  => $data['schedule_id'],
            'booking_date' => $data['booking_date'],
            'total_price'  => $data['total_price'],
            'status'       => 'confirmed',
        ]);
    }

    protected function storeBookingSeats(int $bookingId, array $seats): void
    {
        foreach ($seats as $seatId) {
            BookingSeat::create([
                'booking_id' => $bookingId,
                'seat_id'    => $seatId,
            ]);
        }
    }

    protected function storePayment(int $bookingId, array $payment): void
    {
        Payment::create([
            'booking_id'     => $bookingId,
            'amount'         => $payment['amount'],
            'payment_method' => $payment['payment_method'],
            'transaction_id' => $payment['transaction_id'],
            'status'         => $payment['status'],
            'paid_at'        => $payment['paid_at'],
        ]);
    }
}
