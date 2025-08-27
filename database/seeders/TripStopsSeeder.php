<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripStopsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $tripId = 401; // replace with your actual trip ID

        // Boarding points
        $boardingStations = [
            ['station_id' => 1, 'sequence' => 1], // Sylhet
            ['station_id' => 2, 'sequence' => 2], // Beanibazar
            ['station_id' => 3, 'sequence' => 3], // Srimongol
        ];

        foreach ($boardingStations as $stop) {
            DB::table('trip_stops')->insert([
                'trip_id' => $tripId,
                'station_id' => $stop['station_id'],
                'stop_type' => 'boarding',
                'sequence' => $stop['sequence'],
                'stop_time' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Dropping points
        $droppingStations = [
            ['station_id' => 4, 'sequence' => 1], // Fenchuganj
            ['station_id' => 5, 'sequence' => 2], // Moulvibazar
            ['station_id' => 6, 'sequence' => 3], // Kulaura
            ['station_id' => 7, 'sequence' => 4], // Maulvibazar Sadar
        ];

        foreach ($droppingStations as $stop) {
            DB::table('trip_stops')->insert([
                'trip_id' => $tripId,
                'station_id' => $stop['station_id'],
                'stop_type' => 'dropping',
                'sequence' => $stop['sequence'],
                'stop_time' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
