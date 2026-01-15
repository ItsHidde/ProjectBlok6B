<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScreeningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $screenings = [
            [
                'movie_id' => 1,
                'hall_id' => 1,
                'screening_date' => '2024-07-01',
                'screening_time' => '18:00:00',
            ],
            [
                'movie_id' => 2,
                'hall_id' => 2,
                'screening_date' => '2024-07-01',
                'screening_time' => '20:30:00',
            ],
            [
                'movie_id' => 3,
                'hall_id' => 3,
                'screening_date' => '2024-07-02',
                'screening_time' => '19:00:00',
            ],
        ];
        DB::table('screenings')->insert($screenings);
    }
}
