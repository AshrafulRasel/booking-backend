<?php

namespace App\Services;

use App\Models\TripStop;

class TripStopService
{
    public function getStopsByType($scheduleId, $type)
    {
        return TripStop::stopage($scheduleId, $type);
    }
}

