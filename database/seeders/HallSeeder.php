<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $halls = [
            [
                'name' => 'Hall 1',
                'capacity' => 100,
                'screen_size' => 'Large',
                'cinema_id' => 1,
            ],
            [
                'name' => 'Hall 2',
                'capacity' => 80,
                'screen_size' => 'Medium',
                'cinema_id' => 1,
            ],
            [
                'name' => 'Hall 3',
                'capacity' => 50,
                'screen_size' => 'Small',
                'cinema_id' => 2,
            ],
        ];
        DB::table('halls')->insert($halls);
    }
}
