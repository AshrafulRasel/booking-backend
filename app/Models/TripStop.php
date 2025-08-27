<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripStop extends Model
{
    use HasFactory;

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class, 'station_id');
    }

    public static function stopage($scheduleId, $type)
    {
        return self::with('station')
            ->where('schedule_id', $scheduleId)
            ->where('stop_type', $type)
            ->orderBy('sequence')
            ->get()
            ->map(fn($stop) => [
                'id'        => $stop->station?->id,
                'name'      => $stop->station?->name,
                'stop_time' => $stop->stop_time,
            ]);
    }

}
