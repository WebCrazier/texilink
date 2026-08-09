<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoices</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px; /* Reduced font size for better fit */
            table-layout: fixed; /* Ensures fixed column widths */
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px; /* Reduced padding */
            text-align: left;
            word-wrap: break-word; /* Ensures text wraps within cells */
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            text-align: center;
            font-size: 18px; /* Adjusted heading size */
        }
    </style>
</head>
<body>
<h2>Vehicle Invoices</h2>
<table>
    <thead>
    <tr>
        <th style="width: 5%;">Id</th>
        <th style="width: 10%;">Association</th>
        <th style="width: 15%;">Owner Name</th>
        <th style="width: 10%;">Make</th>
        <th style="width: 10%;">Model</th>
        <th style="width: 15%;">Number Plate</th>
        <th style="width: 15%;">VIN Number</th>
        <th style="width: 10%;">Status</th>
        <th style="width: 10%;">CheckOut Status</th>
        <th style="width: 15%;">Status Changed At</th>
    </tr>
    </thead>
    <tbody>
    @foreach($vehicles as $vehicle)
        <tr>
            <td>{{ $vehicle->id }}</td>
            <td>{{ $vehicle->association->name }}</td>
            <td>{{ $vehicle->owner->owner_name }}</td>
            <td>{{ $vehicle->make }}</td>
            <td>{{ $vehicle->model }}</td>
            <td>{{ $vehicle->number_plate }}</td>
            <td>{{ $vehicle->vin_number }}</td>
            <td>{{ $vehicle->problem_description }}</td>
            <td>
                @if($vehicle->vehicle_payment === 'cash_on_hand')
                    Cash On Hand
                @elseif($vehicle->vehicle_payment === 'payment_with_bank')
                    Payment With Bank
                @elseif($vehicle->vehicle_payment === 'other_payment')
                    Other
                @else
                    -
                @endif
            </td>
            <td>{{ $vehicle->status_changed_at ? $vehicle->status_changed_at->format('Y-m-d H:i') : '-' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
