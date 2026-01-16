<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            [
                'name' => 'Action',
                'description' => 'Fast-paced movies with a lot of physical activities and stunts.',
            ],
            [
                'name' => 'Comedy',
                'description' => 'Movies designed to make the audience laugh.',
            ],
            [
                'name' => 'Drama',
                'description' => 'Serious, narrative-focused movies that explore realistic characters and settings.',
            ],
        ];
        DB::table('genres')->insert($genres);
    }
}
