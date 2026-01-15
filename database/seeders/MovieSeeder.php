<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Inception',
                'director' => 'Christopher Nolan',
                'duration' => 120,
                'age_rating' => '18+',
            ],
            [
                'title' => 'The Matrix',
                'director' => 'The Wachowskis',
                'duration' => 136,
                'age_rating' => '16+',
            ],
            [
                'title' => 'Pulp Fiction',
                'director' => 'Quentin Tarantino',
                'duration' => 154,
                'age_rating' => '18+',
            ],
        ];
        DB::table('movies')->insert($movies);
    }
}
