<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'schedule_id' => $this->schedule_id,
            'boarding_station_id' => $this->boarding_station_id,
            'dropping_station_id' => $this->dropping_station_id,
            'boarding_time' => $this->boarding_time,
            'dropping_time' => $this->dropping_time,
            'booking_date' => $this->booking_date,
            'total_price' => $this->total_price,
            'locked_at' => $this->locked_at,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Booking seats

            // Schedule with related bus & path
            'schedule' => $this->whenLoaded('schedule', function () {
                return [
                    'id' => $this->schedule->id,
                    'bus_id' => $this->schedule->bus_id,
                    'path_id' => $this->schedule->path_id,
                    'departure_time' => $this->schedule->departure_time,
                    'arrival_time' => $this->schedule->arrival_time,
                    'price' => $this->schedule->price,

                    // Include bus info
                    'bus' => $this->schedule->bus ? [
                        'id' => $this->schedule->bus->id,
                        'bus_name' => $this->schedule->bus->bus_name,
                    ] : null,

                    // Include path info
                    'path' => $this->schedule->path ? [
                        'id' => $this->schedule->path->id,
                        'origin' => $this->schedule->path->origin,
                        'destination' => $this->schedule->path->destination,
                    ] : null,
                ];
            }),
        ];
    }
}
