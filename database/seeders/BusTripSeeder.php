<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BusTripSeeder extends Seeder
{
    public function run()
    {
        DB::table('buses')->truncate();
        DB::table('schedules')->truncate();
        DB::table('seats')->truncate();

        // Real Bangladeshi bus company names
        $companyNames = [
            'Hanif Paribahan', 'Ena Transport', 'Green Line Paribahan', 
            'Shohag Paribahan', 'Shyamoli NR Travels', 'Desh Travels', 
            'Econo Express', 'Royal Coach', 'Tisha Group', 'Saintmartin Paribahan',
            'Sakura Paribahan', 'London Express', 'Silk Line', 'Soudia Paribahan',
            'Unique Service', 'Nabil Paribahan', 'Shanti Paribahan', 'TR Travels',
            'Haque Enterprise', 'AK Travels'
        ];

        // 1️⃣ Create 50 buses with random company names
        $buses = [];
        for ($i = 1; $i <= 50; $i++) {
            $company = $companyNames[array_rand($companyNames)];
            $buses[] = [
                'name'            => $company,
                'registration_no' => 'BD-' . rand(10, 99) . '-' . rand(1000, 9999),
                'total_seats'     => 40,
                'seat_layout'    => json_encode(['layout' => '2x2']),
            ];
        }
        DB::table('buses')->insert($buses);

        $busIds = DB::table('buses')->pluck('id')->toArray();

        // 2️⃣ Add 40 seats per bus
        $seats = [];
        foreach ($busIds as $busId) {
            for ($s = 1; $s <= 40; $s++) {
                $seats[] = [
                    'bus_id'      => $busId,
                    'seat_number' => 'S' . str_pad($s, 2, '0', STR_PAD_LEFT),
                ];
            }
        }
        DB::table('seats')->insert($seats);

        // 3️⃣ Generate schedules
        $startTimeBase = Carbon::createFromTime(5, 0);
        $intervalMinutes = 20;
        $travelHours = 7;
        $price = 500;

        $paths = [
            1 => ['origin' => 'Dhaka',  'destination' => 'Sylhet'], 
            2 => ['origin' => 'Sylhet', 'destination' => 'Dhaka']
        ];

        DB::table('paths')->insert($paths);


        $schedules = [];

        for ($day = 0; $day < 7; $day++) {
            foreach ($paths as $pathId => $route) {
                $time = $startTimeBase->copy()->addDays($day);

                for ($i = 0; $i < 50; $i++) {
                    $busId = $busIds[$i];

                    $departure = $time->copy();
                    $arrival = $time->copy()->addHours($travelHours);

                    $schedules[] = [
                        'bus_id'         => $busId,
                        'path_id'        => $pathId,
                        'departure_time' => $departure->format('Y-m-d H:i:s'),
                        'arrival_time'   => $arrival->format('Y-m-d H:i:s'),
                        'price'          => $price,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ];

                    $time->addMinutes($intervalMinutes);
                }
            }
        }

        DB::table('schedules')->insert($schedules);
    }
}
