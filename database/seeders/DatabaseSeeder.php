<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call(BusTripSeeder::class);

        // Define 4 routes
        // $routes = [
        //     ['origin' => 'Dhaka', 'destination' => 'Sylhet', 'distance_km' => 240],
        //     ['origin' => 'Sylhet', 'destination' => 'Dhaka', 'distance_km' => 240],
        //     ['origin' => 'Dhaka', 'destination' => 'Chittagong', 'distance_km' => 250],
        //     ['origin' => 'Chittagong', 'destination' => 'Dhaka', 'distance_km' => 250],
        // ];

        // foreach ($routes as $routeData) {
        //     // Insert route
        //     $routeId = DB::table('paths')->insertGetId([
        //         'origin' => $routeData['origin'],
        //         'destination' => $routeData['destination'],
        //         'distance_km' => $routeData['distance_km'],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);

        //     // Create 3 buses per route
        //     for ($b = 1; $b <= 3; $b++) {
        //         $busName = "{$routeData['origin']} to {$routeData['destination']} Bus {$b}";
        //         $busId = DB::table('buses')->insertGetId([
        //             'name' => $busName,
        //             'registration_no' => strtoupper(substr($routeData['origin'], 0, 3)) . "-BUS-" . rand(100, 999),
        //             'total_seats' => 40,
        //             'created_at' => now(),
        //             'updated_at' => now(),
        //         ]);

        //         // Create 40 seats for this bus
        //         $seatData = [];
        //         for ($s = 1; $s <= 40; $s++) {
        //             $seatData[] = [
        //                 'bus_id' => $busId,
        //                 'seat_number' => 'S' . $s,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ];
        //         }
        //         DB::table('seats')->insert($seatData);

        //         // Create 7 schedules for next 7 days
        //         for ($day = 0; $day < 7; $day++) {
        //             $departure = Carbon::now()->addDays($day)->setTime(8 + $b, 0);
        //             $arrival = (clone $departure)->addHours(6);
        //             $price = 600 + ($b * 50);

        //             DB::table('schedules')->insert([
        //                 'bus_id' => $busId,
        //                 'path_id' => $routeId,
        //                 'departure_time' => $departure,
        //                 'arrival_time' => $arrival,
        //                 'price' => $price,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ]);
        //         }
        //     }
        // }
    }
}
