<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $reservations = [
            [
                'name'       => 'Budi Santoso',
                'phone'      => '0812 3456 7890',
                'date'       => now()->addDays(1)->format('Y-m-d'),
                'time'       => '19:00',
                'party_size' => 4,
                'status'     => 'pending',
            ],
            [
                'name'       => 'Siti Rahayu',
                'phone'      => '0813 9876 5432',
                'date'       => now()->addDays(2)->format('Y-m-d'),
                'time'       => '12:30',
                'party_size' => 2,
                'status'     => 'confirmed',
            ],
            [
                'name'       => 'Andi Wijaya',
                'phone'      => '0856 1234 5678',
                'date'       => now()->addDays(3)->format('Y-m-d'),
                'time'       => '18:00',
                'party_size' => 6,
                'status'     => 'pending',
            ],
            [
                'name'       => 'Maria Gonzales',
                'phone'      => '0878 5555 1234',
                'date'       => now()->addDays(1)->format('Y-m-d'),
                'time'       => '20:00',
                'party_size' => 3,
                'status'     => 'cancelled',
            ],
            [
                'name'       => 'Jason William',
                'phone'      => '0821 7777 8888',
                'date'       => now()->addDays(4)->format('Y-m-d'),
                'time'       => '13:00',
                'party_size' => 5,
                'status'     => 'confirmed',
            ],
        ];

        foreach ($reservations as $data) {
            Reservation::create($data);
        }
    }
}
