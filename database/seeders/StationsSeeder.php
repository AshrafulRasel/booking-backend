<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $stations = [
            'Sylhet',
            'Beanibazar',
            'Srimongol',
            'Fenchuganj',
            'Moulvibazar',
            'Kulaura',
            'Maulvibazar Sadar',
        ];

        foreach ($stations as $station) {
            DB::table('stations')->insert([
                'name' => $station,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
