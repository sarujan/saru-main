<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>NCG Special Hire - Quotation</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 10;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            font-size: 10px;
        }

        .table-bordered {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .table-bordered td,
        .table-bordered th {
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            text-align: left;
        }

        .table-bordered th {
            background-color: #f8f9fa;
            color: #2d3748;
            font-weight: 600;
        }

        .table-bordered tr:hover {
            background-color: #f5f6fa;
        }

        h3 {
            color: #2d3748;
            margin: 10px 0;
            font-size: 1.5em;
        }

        span {
            display: inline-block;
            margin: 2px 0;
        }

        b {
            color: #2d3748;
            font-weight: 600;
        }

        [style*="color:red"] {
            color: #e53e3e !important;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
     <style>
        body {
        font-size: 12px;
        background-color: #fff;
        margin: 30px;
        }

        @page {
        size: A4;
        margin: 20mm;
        }

        table th,
        table td {
        vertical-align: middle !important;
        padding: 4px 5px;
        }

        .table thead th {
        background-color: #f1f1f1;
        color: #000;
        font-weight: bold;
        }

        .report-title {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
        <tr>
            <!-- Left Column: Logo + Title -->
            <td style="width: 40%; vertical-align: top; padding: 16px; text-align: left;">
                <div style="padding: 0; margin: 0;">
                    <!-- Logo -->
                    <img src="{{ public_path('assets/img/ncg.jpg') }}" alt="Magiya Logo" style="width: 220px; height: auto; margin-bottom: 12px; margin-left: -20px; margin-top: -90px;">
                </div>

            </td>

            <!-- Right Column: Report Details -->
            <td style="width: 60%; vertical-align: top; padding: 16px; background: #ffffff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);text-align: right;">
               

                <h1 style="font-size: 22px; color: white; background-color: #045cb4; margin: 0; padding: 8px;">
                    Quotation Special Hire
                </h1>
                <p style="margin: 4px 0 0 0; font-size: 16px;">
                    No. 157 Y, Kabellaowita, Weniwelkola, <br>Polgasowita.
                </p>
                <p style="margin: 4px 0 0 0; font-size: 16px;">
                    074 289 3612 
                </p>
                <p style="margin: 4px 0 0 0; font-size: 16px;">
                 specialhire.ncgexpress@ncg.lk
                </p>
                <p style="margin: 4px 0 0 0; font-size: 12px;">
                    Quotation Generated on {{ \Carbon\Carbon::now()->format('l jS F Y, h:i:s A') }}
                </p>


            </td>
        </tr>
    </table>


    <!-- Quotation Details -->
<table style="width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 15px; font-size: 12px;">
    <tr>
        <td style="width: 25%; font-weight: bold;">Company Name:</td>
        <td style="width: 25%;">Zuse</td>
        <td style="width: 25%; font-weight: bold;">Customer Name:</td>
        <td style="width: 25%;">{{ $data['customer_name'] ?? '' }}</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Contact Number:</td>
        <td>{{ $data['phone_number'] ?? '' }}</td>
        <td style="font-weight: bold;">Email Address:</td>
        <td>{{ $data['email_address'] ?? '' }}</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Quotation No:</td>
        <td>{{ $data['quotation_no'] ?? '' }}</td>
        <td></td>
        <td></td>
    </tr>
</table>

<!-- Pick-up Details -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 12px; table-layout: fixed;">
    <thead>
        <tr style="background-color: #f1f1f1;">
            <th style="padding: 8px; text-align: left; width: 50%;">Pick-up Location</th>
            <th style="padding: 8px; text-align: left; width: 25%;">Date</th>
            <th style="padding: 8px; text-align: left; width: 25%;">Time</th>
        </tr>
    </thead>
    <tbody>
        <tr style="vertical-align: top;">
            <td style="padding: 8px; word-wrap: break-word;">{{ $data['pickup_location'] ?? '' }}</td>
            <td style="padding: 8px;">{{ $data['pickup_date'] ?? '' }}</td>
            <td style="padding: 8px;">
                {{ !empty($data['pickup_time']) ? \Carbon\Carbon::parse($data['pickup_time'])->format('h:i A') : '' }}
            </td>
        </tr>
    </tbody>
</table>

<!-- Drop-off Details -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; table-layout: fixed;">
    <thead>
        <tr style="background-color: #f1f1f1;">
            <th style="padding: 8px; text-align: left; width: 50%;">Drop-off Location</th>
            <th style="padding: 8px; text-align: left; width: 25%;">Date</th>
            <th style="padding: 8px; text-align: left; width: 25%;">Time</th>
        </tr>
    </thead>
    <tbody>
        <tr style="vertical-align: top;">
            <td style="padding: 8px; word-wrap: break-word;">{{ end($data['drop_locations']) }}</td>
            <td style="padding: 8px;">{{ $data['drop_date'] ?? '' }}</td>
            <td style="padding: 8px;">
                {{ !empty($data['drop_time']) ? \Carbon\Carbon::parse($data['drop_time'])->format('h:i A') : '' }}
            </td>
        </tr>
    </tbody>
</table>


<!-- Vehicle Table -->
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; border: 1px solid #ccc;">
    <thead>
        <tr style="background-color: #045cb4; color: white;">
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">Model</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">No. of<br> Vehicles</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">Seating<br> Capacity</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">Description</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">Mileage</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ccc;">Total Cost</th>
        </tr>
    </thead>
    <tbody>
        <tr> 
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $data['bus_type_name'] ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">01</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $data['seating_capacity'] ?? 'N/A' }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">From {{ $data['pickup_location'] ?? '' }} <br>To {{ implode(', ', $data['drop_locations']) }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $data['total_distance'] ?? '' }} Km
</td>
<td style="padding: 8px; border: 1px solid #ccc;">
    LKR {{ number_format($data['estimated_amount'] ?? 0) }}
</td>

        </tr>
    </tbody>
</table>

<!-- Extra Charges and Route Info -->
<div style="width: 100%; margin-top: 20px; font-size: 12px; color: #000;">
    <h3 style="margin-bottom: 6px; color: #2d3748;">Extra Charges and Route Info</h3>
    <ul style="padding-left: 18px; margin: 0;">
        <li><strong>Exceeding Per Kilometer</strong> will be charged Rs 300.00</li>
        <li><strong>Exceeding per hour</strong> will be charged Rs 1500.00</li>
        <li><strong>Route</strong> - Normal Way</li>
    </ul>
</div>

<!-- Payment Information -->
<div style="width: 100%; margin-top: 20px; font-size: 12px; color: #000;">
    <h3 style="margin-bottom: 6px; color: #2d3748;">Payment Information</h3>
    <ul style="padding-left: 18px; margin: 0;">
        <li>Account No. : <strong>1934 1401 7578</strong></li>
        <li>Account Name : <strong>NCG EXPRESS (PVT) LTD</strong></li>
        <li>Bank Name : <strong>Sampath Bank, Nugegoda</strong></li>
    </ul>
</div>

<!-- Terms and Conditions -->
<div style="margin-top: 20px; font-size: 12px;">
    <h3 style="margin-bottom: 6px; color: #2d3748;">Terms and Conditions</h3>
    <ul style="padding-left: 18px; margin: 0;">
        <li>This quotation is valid for 7 days.</li>
        <li>The booking must be confirmed within 3 working days in order to avoid any inconvenience.</li>
        <li>Once we receive confirmation of the hire, kindly arrange 50% payment in advance of the full payment for receiving the bus. The balance payment should be arranged before the hire date.</li>
        <li>Any cancellations are compel to hold 10% from the advance payment.</li>
        <li>No extra charges will be incurred for the first 5 Km exceeding the due destination. There will be an additional charge from the 6th Km onwards.</li>
        <li>Any changes in the destination may require written permission from a higher official of NCG EXPRESS (PRIVATE) LIMITED.</li>
        <li><strong>Note:</strong> If the hire is more than a day, we request that you provide food and accommodation to the driver. In order to provide you with an exceptional service, we kindly appreciate if the above points can be adhered to.</li>
        <li>Please do not hesitate to contact us on <strong>074 289 3612</strong> for further information.</li>
    </ul>
</div>


  <table style="width: 100%; border-top: 1px solid #ccc; padding-top: 5px; margin-top: 0px; margin-left: -5px;" cellspacing="0" cellpadding="0">
    <tr>
        <td style="text-align: center; font-size: 11px; color: #555;">
            <p style="margin: 0;">
                &copy; 2025 NCG Express. All Rights Reserved. Carefully Handcrafted by<strong>Zuse Technologies</strong>.
            </p>
        </td>
    </tr>
</table>

<!-- Footer End -->

</body>

</html>
