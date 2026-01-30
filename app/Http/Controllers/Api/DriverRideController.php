<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DriverLocation;
use App\Models\Ride;
use App\Services\RideService;
use Illuminate\Support\Facades\DB;

class DriverRideController extends Controller
{
    public function __construct(private readonly RideService $rideService)
    {
    }

    public function updateLocation(Request $request)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $loc = DriverLocation::updateOrCreate(
            ['driver_id' => $actorId],
            ['lat' => $data['lat'], 'lng' => $data['lng'], 'recorded_at' => now()]
        );

        return response()->success([
            'data' => $loc->fresh(['driver']),
        ]);
    }

    public function nearby(Request $request)
    {
        $data = $request->validate([
            'lat'       => ['required', 'numeric', 'between:-90,90'],
            'lng'       => ['required', 'numeric', 'between:-180,180'],
            'radius_km' => ['required', 'numeric', 'min:0.1', 'max:200'],
        ]);

        $lat = (float) $data['lat'];
        $lng = (float) $data['lng'];
        $radiusKm = (float) $data['radius_km'];

        $latDelta = $radiusKm / 111.0;

        $lngDelta = $radiusKm / (111.0 * max(cos(deg2rad($lat)), 0.000001));

        $minLat = $lat - $latDelta;
        $maxLat = $lat + $latDelta;
        $minLng = $lng - $lngDelta;
        $maxLng = $lng + $lngDelta;

        $candidates = Ride::query()
            ->where('status', Ride::STATUS_PENDING)
            ->whereBetween('pickup_lat', [$minLat, $maxLat])
            ->whereBetween('pickup_lng', [$minLng, $maxLng])
            ->limit(300)
            ->get();

        $rides = $candidates->map(function ($ride) use ($lat, $lng) {
            $ride->distance_km = $this->haversineKm(
                $lat,
                $lng,
                (float) $ride->pickup_lat,
                (float) $ride->pickup_lng
            );
            return $ride;
        })
        ->filter(fn ($ride) => $ride->distance_km <= $radiusKm)
        ->sortBy('distance_km')
        ->values()
        ->take(50)
        ->values();

        return response()->success([
            'data' => $rides,
            'meta' => [
                'count' => $rides->count(),
            ],
        ]);
    }

    public function claim(Request $request, Ride $ride)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $updated = $this->rideService->claimRide(
            rideId: $ride->id,
            driverId: $actorId
        );

        return response()->success([
            'data' => $updated,
        ]);
    }

    public function complete(Request $request, Ride $ride)
    {
        $actorId = (int) $request->attributes->get('actor_id');

        $updated = $this->rideService->markDriverComplete(
            rideId: $ride->id,
            driverId: $actorId
        );

        return response()->success([
            'data' => $updated,
        ]);
    }


    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2)
    {
        $earthRadiusKm = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }
}
