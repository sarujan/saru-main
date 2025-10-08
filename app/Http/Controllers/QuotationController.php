<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ConfirmQuotation;
use App\Models\TripVehicle;

class QuotationController extends Controller

{

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'nullable|string',
            'customer_name' => 'required|string',
            'phone_number' => 'required|string',
            'email_address' => 'required|email',
            'special_requests' => 'nullable|string',
            'bus_type_id' => 'required|integer',
            'hire_type' => 'required|string',
            'number_of_buses' => 'required|integer|min:1',
            'pickup_location' => 'required|string',
            'drop_locations' => 'required|array',
            'total_distance' => 'required|numeric',
            'estimated_amount' => 'required|numeric',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'drop_date' => 'required|date',
            'drop_time' => 'required',
        ]);


            // Get the next sequence number
            $count = Quotation::count() + 1;
            $branchCode = 'SP'; // You can make this dynamic if needed
            $prefix = 'NCG/' . $branchCode . '/QU/' . $count;
            $busCount = $validated['number_of_buses'];
            $datePart = now()->format('d.m.y');
            $quotationNo = $prefix . '/' . $busCount . '/' . $datePart;

        $quotation = Quotation::create([
            'quotation_no' => $quotationNo,
            ...$validated,
            'drop_locations' => json_encode($validated['drop_locations']),
        ]);


            return response()->json(['success' => true, 'id' => $quotation->id, 'quotation_no' => $quotationNo]);
    }

    public function downloadPDF(Request $request)
    {
        $data = json_decode($request->quotation_data, true);

        // Ensure quotation number is available from DB if not sent from frontend
        if (!isset($data['quotation_no']) && isset($data['id'])) {
            $data['quotation_no'] = Quotation::find($data['id'])?->quotation_no;
        }

        // Ensure bus type name and seating capacity are available using bus_type_id
        if (isset($data['bus_type_id'])) {
            $vehicle = TripVehicle::find($data['bus_type_id']);
            if ($vehicle) {
                // Set bus_type_name if not already present
                if (!isset($data['bus_type_name'])) {
                    $data['bus_type_name'] = $vehicle->vehicle_name;
                }

                // Always set seating_capacity
                $data['seating_capacity'] = $vehicle->seating_capacity;
            }
        }

        // Generate the PDF
        $pdf = Pdf::loadView('pdf.quotation', ['data' => $data]);

        return $pdf->download('quotation-summary.pdf');
    }

    public function confirmQuotation(Request $request)
    {
        $request->validate([
            'quotation_id' => 'required|exists:quotations,id',
        ]);

        $confirmed = ConfirmQuotation::create([
            'quotation_id' => $request->quotation_id,
            'confirmed_by' => auth()->check() ? auth()->user()->name : 'guest',
        ]);

        return response()->json(['success' => true]);
    }

}


