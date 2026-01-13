<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CinemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cinemas = [
            [
                'name' => 'Cinema Paradiso',
                'adress' => '123 Movie St, Filmtown',
                'amount_of_halls' => 5,
                'price' => 12.50,
                'hall_id' => 1,
            ],
            [
                'name' => 'Silver Screen Cinema',
                'adress' => '456 Cinema Ave, Movieland',
                'amount_of_halls' => 8,
                'price' => 15.00,
                'hall_id' => 2,
            ],
            [
                'name' => 'Starplex Theaters',
                'adress' => '789 Film Blvd, Screen City',
                'amount_of_halls' => 10,
                'price' => 10.00,
                'hall_id' => 3,
            ],
        ];
    }
}
