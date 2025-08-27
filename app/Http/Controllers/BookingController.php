<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeatLockRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Jobs\SendBookingEmail;
use App\Models\Booking;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;


class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }
    
    /**
     * update the booking after making the payment
     */
    public function paymentUpdate(StoreBookingRequest $request)
    {
        try {
            $booking = $this->bookingService->bookingUpdate($request->validated());
            
            SendBookingEmail::dispatch($booking);

            return response()->json([
                'message'    => 'Booking created successfully.',
                'booking_id' => $booking->id,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Booking creation failed.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function lockSeats(SeatLockRequest $request) {

        try {
           $booking = $this->bookingService->seatLock($request->validated());
            return response()->json([
                'message'    => 'Seat has been locked for the booking.',
                'booking_id' => urlencode(Crypt::encryptString($booking->id)),
                'locked_at'  => Carbon::parse($booking->locked_at)->format('Y-m-d H:i:s'),

            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Seat Locking  failed.',
                'error'   => $e->getMessage(),
            ], 500);
        }
 
    }

    public function showBooking($id)
    {
        try {
            
            $bookingId = Crypt::decryptString($id);
            
            $booking = Booking::with(
                'bookingSeats:id,booking_id,seat_id', 
                'schedule.bus:id,name,registration_no', 
                'schedule.path:id,origin,destination',
                'boardingStation:id,name',
                'droppingStation:id,name'
                )->findOrFail($bookingId);

            return response()->json([
                'booking' => $booking,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    
}
