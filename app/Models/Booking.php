<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'schedule_id',
        'booking_date',
        'total_price',
        'locked_at',
        'boarding_station_id',
        'dropping_station_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function boardingStation() {
        return $this->belongsTo(Station::class, 'boarding_station_id');
    }

    public function droppingStation() {
        return $this->belongsTo(Station::class, 'dropping_station_id');
    }


    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function bookingSeats()
    {
        return $this->hasMany(BookingSeat::class);
    }
}
