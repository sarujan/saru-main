<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use App\Models\OutsideHire; // ✅ Corrected: Capital 'A' in App

class TripVehicle extends Model
{
    protected $fillable = [
        'vehicle_name',
        'registration_number',
        'type',
        'seating_capacity',
        'status',
    ];

    
   
}
