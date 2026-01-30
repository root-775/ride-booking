<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::query()
            ->with(['passenger', 'driver', 'claimer'])
            ->latest('id')
            ->paginate(10);

        return view('admin.rides.index', compact('rides'));
    }

    public function show(Ride $ride)
    {
        $ride->load(['passenger', 'driver', 'claimer']);

        return view('admin.rides.show', compact('ride'));
    }
}
