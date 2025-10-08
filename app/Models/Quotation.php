<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $fillable = [
    'quotation_no',
    'company_name', // ✅ add this
    'customer_name',
    'phone_number',
    'email_address',
    'special_requests',
    'bus_type_id',
    'hire_type',
    'number_of_buses',
    'pickup_location',
    'drop_locations',
    'total_distance',
    'estimated_amount',

    // ✅ Add these
    'pickup_date',
    'pickup_time',
    'drop_date',
    'drop_time',
];


    public function busType()
{
    return $this->belongsTo(\App\Models\TripVehicle::class, 'bus_type_id');
}

}
