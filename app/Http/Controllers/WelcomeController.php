<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TripVehicle;
use App\Models\Quotation;

class WelcomeController extends Controller
{
    public function index()
    {
        $busTypes = TripVehicle::pluck('vehicle_name', 'id');
        return view('welcome', compact('busTypes'));
    }

   
}
