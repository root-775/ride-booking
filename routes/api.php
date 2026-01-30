<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\PassengerRideController;
use App\Http\Controllers\Api\DriverRideController;


Route::any('/', function (Request $request) {
    return response()->success([]);
});
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::middleware(['throttle:60,1', 'actor_id'])->group(function () {

    // Passenger
    Route::prefix('passenger')->group(function () {
        Route::post('/rides', [PassengerRideController::class, 'store']);
        Route::post('/rides/{ride}/approve', [PassengerRideController::class, 'approve']);
        Route::post('/rides/{ride}/complete', [PassengerRideController::class, 'complete']);
    });

    // Driver
    Route::prefix('driver')->group(function () {
        Route::post('/location', [DriverRideController::class, 'updateLocation']);
        Route::get('/rides/nearby', [DriverRideController::class, 'nearby']);
        Route::post('/rides/{ride}/claim', [DriverRideController::class, 'claim']);
        Route::post('/rides/{ride}/complete', [DriverRideController::class, 'complete']);
    });

});