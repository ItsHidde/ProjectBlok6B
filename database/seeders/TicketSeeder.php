<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tickets = [
            [
                'seat_number' => 'A1',
                'price' => 10.00,
                'status' => 'available',
                'screening_id' => 1,
                'user_id' => 1,
            ],
            [
                'seat_number' => 'A2',
                'price' => 10.00,
                'status' => 'available',
                'screening_id' => 1,
                'user_id' => 2,
            ],
            [
                'seat_number' => 'B1',
                'price' => 12.50,
                'status' => 'sold',
                'screening_id' => 2,
                'user_id' => 1,
            ],
        ];
        DB::table('tickets')->insert($tickets);
    }
}
