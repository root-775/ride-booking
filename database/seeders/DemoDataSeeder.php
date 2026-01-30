<?php

namespace Database\Seeders;

use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Passenger
        $passenger = User::factory()
            ->passenger()
            ->create([
                'name' => 'Passenger A',
            ]);

        // Driver
        $driver = User::factory()
            ->driver()
            ->create([
                'name' => 'Driver B',
            ]);

        // Pending ride (for nearby search)
        Ride::factory()->create([
            'passenger_id' => $passenger->id,
        ]);

        // Claimed ride
        Ride::factory()
            ->claimed($driver)
            ->create([
                'passenger_id' => $passenger->id,
            ]);

        // Active ride
        Ride::factory()
            ->active($driver)
            ->create([
                'passenger_id' => $passenger->id,
            ]);

        // Completed ride
        Ride::factory()
            ->completed($driver)
            ->create([
                'passenger_id' => $passenger->id,
            ]);
    }
}
