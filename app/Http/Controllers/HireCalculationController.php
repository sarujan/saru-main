<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LyceumHire;
use App\Models\OutsideHire;

class HireCalculationController extends Controller
{
    public function calculate(Request $request)
    {
        $request->validate([
            'hire_type' => 'required|in:Lyceum,Outside',
            'bus_type_id' => 'required|exists:trip_vehicles,id',
            'distance' => 'required|numeric|min:0',
        ]);

        $hireType = $request->hire_type;
        $busTypeId = $request->bus_type_id;
        $distance = $request->distance;

        $hire = null;

        if ($hireType === 'Lyceum') {
            $hire = LyceumHire::where('trip_vehicle_id', $busTypeId)->where('status', 'active')->first();
        } else {
            $hire = OutsideHire::where('trip_vehicle_id', $busTypeId)->where('status', 'active')->first();
        }

        if (!$hire) {
            return response()->json(['error' => 'Pricing details not found.'], 404);
        }

        $kmStart = (float) $hire->km_start;
        $kmEnd = (float) $hire->km_end;
        $fixedRate = (float) $hire->fixed_rate;
        $extraRate = (float) $hire->extra_km_rate;

        $total = $distance <= $kmEnd
            ? $fixedRate
            : $fixedRate + (($distance - $kmEnd) * $extraRate);

        return response()->json([
            'total' => round($total, 2),
            'details' => [
                'fixed_rate' => $fixedRate,
                'extra_rate' => $extraRate,
                'km_end' => $kmEnd,
                'used_km' => $distance,
            ]
        ]);
    }
}
