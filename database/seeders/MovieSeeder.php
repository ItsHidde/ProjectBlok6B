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
                'age_rating' => 18,
                'price' => '9.99',
                'genre_id' => 1,
            ],
            [
                'title' => 'The Matrix',
                'director' => 'The Wachowskis',
                'duration' => 136,
                'age_rating' => 16,
                'price' => '15.00',
                'genre_id' => 1,
            ],
            [
                'title' => 'Pulp Fiction',
                'director' => 'Quentin Tarantino',
                'duration' => 154,
                'age_rating' => 18,
                'price' => '20.00',
                'genre_id' => 2,
            ],
            [
                'title' => 'The Lion King',
                'director' => 'Roger Allers',
                'duration' => 88,
                'age_rating' => 6,
                'price' => '7.50',
                'genre_id' => 3,
            ],
            [
                'title' => 'Toy Story',
                'director' => 'John Lasseter',
                'duration' => 81,
                'age_rating' => 0,
                'price' => '5.00',
                'genre_id' => 3,
            ],
            [
                'title' => 'The Godfather',
                'director' => 'Francis Ford Coppola',
                'duration' => 175,
                'age_rating' => 12,
                'price' => '25.00',
                'genre_id' => 2,
            ]
        ];
        DB::table('movies')->insert($movies);
    }
}
