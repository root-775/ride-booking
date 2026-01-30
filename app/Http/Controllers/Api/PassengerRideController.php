<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ride;
use App\Services\RideService;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PassengerRideController extends Controller
{
    public function __construct(private readonly RideService $rideService)
    {
    }

    public function store(Request $request)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $data = $request->validate([
            'pickup_lat' => ['required', 'numeric', 'between:-90,90'],
            'pickup_lng' => ['required', 'numeric', 'between:-180,180'],
            'dest_lat'   => ['required', 'numeric', 'between:-90,90'],
            'dest_lng'   => ['required', 'numeric', 'between:-180,180'],
        ]);

        $ride = Ride::create([
            'passenger_id' => $actorId,
            'pickup_lat'   => $data['pickup_lat'],
            'pickup_lng'   => $data['pickup_lng'],
            'dest_lat'     => $data['dest_lat'],
            'dest_lng'     => $data['dest_lng'],
            'status'       => Ride::STATUS_PENDING,
        ]);


        return response()->success([
            'data' => $ride->fresh(['passenger', 'claimer', 'driver']),
        ]);
    }

    public function approve(Request $request, Ride $ride)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $data = $request->validate([
            'driver_id' => ['required', 'integer', 'min:1'],
        ]);

        $updated = $this->rideService->approveDriver(
            rideId: $ride->id,
            passengerId: $actorId,
            driverId: (int) $data['driver_id']
        );

        return response()->success([
            'data' => $updated,
        ]);
    }

    
    public function complete(Request $request, Ride $ride)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $updated = $this->rideService->markPassengerComplete(
            rideId: $ride->id,
            passengerId: $actorId
        );

        return response()->success([
            'data' => $updated,
        ]);
    }
}
