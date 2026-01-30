<?php

namespace App\Services;

use App\Models\Ride;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RideService
{
    public function claimRide(int $rideId, int $driverId): Ride
    {
        return DB::transaction(function () use ($rideId, $driverId) {
            $ride = Ride::query()
                ->whereKey($rideId)
                ->lockForUpdate()
                ->firstOrFail();

            $driver = User::query()->whereKey($driverId)->firstOrFail();

            if (!$driver->isDriver()) {
                throw ValidationException::withMessages([
                    'driver_id' => ['User is not a driver.'],
                ]);
            }

            if ($ride->status !== Ride::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'ride' => ["Ride cannot be claimed in status {$ride->status}."],
                ]);
            }

            $ride->status = Ride::STATUS_CLAIMED;
            $ride->claimed_by_driver_id = $driver->id;
            $ride->claimed_at = now();

            $ride->driver_id = null;
            $ride->approved_at = null;

            $ride->save();

            return $ride->fresh(['passenger', 'claimer', 'driver']);
        });
    }

    public function approveDriver(int $rideId, int $passengerId, int $driverId): Ride
    {
        return DB::transaction(function () use ($rideId, $passengerId, $driverId) {
            $ride = Ride::query()
                ->whereKey($rideId)
                ->lockForUpdate()
                ->firstOrFail();

            $passenger = User::query()->whereKey($passengerId)->firstOrFail();

            $driver = User::query()->whereKey($driverId)->firstOrFail();

            if (!$passenger->isPassenger()) {
                throw ValidationException::withMessages([
                    'passenger_id' => ['User is not a passenger.'],
                ]);
            }

            if (!$driver->isDriver()) {
                throw ValidationException::withMessages([
                    'driver_id' => ['User is not a driver.'],
                ]);
            }

            if ($ride->passenger_id !== null && $ride->passenger_id !== $passenger->id) {
                throw ValidationException::withMessages([
                    'ride' => ['Passenger is not allowed to approve this ride.'],
                ]);
            }

            if ($ride->status !== Ride::STATUS_CLAIMED) {
                throw ValidationException::withMessages([
                    'ride' => ["Ride cannot be approved in status {$ride->status}."],
                ]);
            }

            if ((int) $ride->claimed_by_driver_id !== (int) $driver->id) {
                throw ValidationException::withMessages([
                    'driver_id' => ['This driver did not claim the ride.'],
                ]);
            }

            $ride->status = Ride::STATUS_ACTIVE;
            $ride->driver_id = $driver->id;
            $ride->approved_at = now();

            $ride->save();

            return $ride->fresh(['passenger', 'claimer', 'driver']);
        });
    }

    public function markPassengerComplete(int $rideId, int $passengerId): Ride
    {
        return DB::transaction(function () use ($rideId, $passengerId) {
            $ride = Ride::query()
                ->whereKey($rideId)
                ->lockForUpdate()
                ->firstOrFail();

            $passenger = User::query()->whereKey($passengerId)->firstOrFail();

            if (!$passenger->isPassenger()) {
                throw ValidationException::withMessages([
                    'passenger_id' => ['User is not a passenger.'],
                ]);
            }

            if ($ride->passenger_id !== null && $ride->passenger_id !== $passenger->id) {
                throw ValidationException::withMessages([
                    'ride' => ['Passenger is not allowed to complete this ride.'],
                ]);
            }

            if (!in_array($ride->status, [Ride::STATUS_ACTIVE, Ride::STATUS_CLAIMED], true)) {
                throw ValidationException::withMessages([
                    'ride' => ["Ride cannot be completed in status {$ride->status}."],
                ]);
            }

            if ($ride->passenger_completed_at === null) {
                $ride->passenger_completed_at = now();
            }

            $this->finalizeCompletionIfBothDone($ride);

            $ride->save();

            return $ride->fresh(['passenger', 'claimer', 'driver']);
        });
    }

    public function markDriverComplete(int $rideId, int $driverId): Ride
    {
        return DB::transaction(function () use ($rideId, $driverId) {
            $ride = Ride::query()
                ->whereKey($rideId)
                ->lockForUpdate()
                ->firstOrFail();

            $driver = User::query()->whereKey($driverId)->firstOrFail();

            if (!$driver->isDriver()) {
                throw ValidationException::withMessages([
                    'driver_id' => ['User is not a driver.'],
                ]);
            }

            if ($ride->driver_id === null || (int) $ride->driver_id !== (int) $driver->id) {
                throw ValidationException::withMessages([
                    'ride' => ['Driver is not assigned to this ride.'],
                ]);
            }

            if ($ride->status !== Ride::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'ride' => ["Ride cannot be completed in status {$ride->status}."],
                ]);
            }

            if ($ride->driver_completed_at === null) {
                $ride->driver_completed_at = now();
            }

            $this->finalizeCompletionIfBothDone($ride);

            $ride->save();

            return $ride->fresh(['passenger', 'claimer', 'driver']);
        });
    }

    private function finalizeCompletionIfBothDone(Ride $ride): void
    {
        $passengerDone = $ride->passenger_completed_at !== null;
        $driverDone    = $ride->driver_completed_at !== null;

        if ($passengerDone && $driverDone) {
            if ($ride->completed_at === null) {
                $ride->completed_at = now();
            }
            $ride->status = Ride::STATUS_COMPLETED;
        }
    }
}
