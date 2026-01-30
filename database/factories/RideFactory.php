<?php

namespace Database\Factories;

use App\Models\Ride;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ride>
 */
class RideFactory extends Factory
{
    protected $model = Ride::class;
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'passenger_id' => User::factory()->passenger(),
            'pickup_lat' => $this->faker->latitude(),
            'pickup_lng' => $this->faker->longitude(),
            'dest_lat' => $this->faker->latitude(),
            'dest_lng' => $this->faker->longitude(),
            'status' => Ride::STATUS_PENDING,
        ];
    }


    public function claimed(User $driver)
    {
        return $this->state(fn () => [
            'status' => Ride::STATUS_CLAIMED,
            'claimed_by_driver_id' => $driver->id,
            'claimed_at' => now(),
        ]);
    }

    public function active(User $driver)
    {
        return $this->state(fn () => [
            'status' => Ride::STATUS_ACTIVE,
            'claimed_by_driver_id' => $driver->id,
            'driver_id' => $driver->id,
            'claimed_at' => now()->subMinutes(5),
            'approved_at' => now(),
        ]);
    }

    public function completed(User $driver)
    {
        return $this->active($driver)->state(fn () => [
            'status' => Ride::STATUS_COMPLETED,
            'passenger_completed_at' => now()->subMinutes(1),
            'driver_completed_at' => now()->subMinutes(1),
            'completed_at' => now(),
        ]);
    }
}
