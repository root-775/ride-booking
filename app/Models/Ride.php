<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Ride extends Model
{
    use HasFactory;


    protected $fillable = [
        'passenger_id',
        'driver_id',
        'claimed_by_driver_id',
        'pickup_lat',
        'pickup_lng',
        'dest_lat',
        'dest_lng',
        'status',
        'claimed_at',
        'approved_at',
        'passenger_completed_at',
        'driver_completed_at',
        'completed_at',
    ];

    protected $casts = [
        'pickup_lat' => 'float',
        'pickup_lng' => 'float',
        'dest_lat' => 'float',
        'dest_lng' => 'float',
        'claimed_at' => 'datetime',
        'approved_at' => 'datetime',
        'passenger_completed_at' => 'datetime',
        'driver_completed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUS_PENDING   = 'PENDING';
    public const STATUS_CLAIMED   = 'CLAIMED';
    public const STATUS_ACTIVE    = 'ACTIVE';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function claimer()
    {
        return $this->belongsTo(User::class, 'claimed_by_driver_id');
    }

    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isClaimed()
    {
        return $this->status === self::STATUS_CLAIMED;
    }

    public function isActive()
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function passengerMarkedCompleted()
    {
        return $this->passenger_completed_at !== null;
    }

    public function driverMarkedCompleted()
    {
        return $this->driver_completed_at !== null;
    }

    public function fullyCompleted()
    {
        return $this->passengerMarkedCompleted() && $this->driverMarkedCompleted();
    }
}
