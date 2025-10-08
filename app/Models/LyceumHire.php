<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LyceumHire extends Model
{
       protected $fillable = [
        'trip_vehicle_id',  // Add this
        // 'km_start',
        'km_end',
        'fixed_rate',
        'extra_km_rate',
        'approved_hours',
        'extra_hours',
        'status',
    ];

     public function tripVehicle()
    {
        return $this->belongsTo(TripVehicle::class);
    }
}
