<!DOCTYPE html>
<html>
<head>
    <title>Invoice for Vehicle #{{ $vehicle->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            overflow-x: auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
            font-size:13px;
        }
        th {
            background-color: #f2f2f2;
        }

    </style>
</head>
<body>
<h1>Invoice</h1>
<table>
    <tr>
        <th>Association</th>
        <td>{{ $vehicle->association->name }}</td>
    </tr>
    <tr>
        <th>Owner Name</th>
        <td>{{ $vehicle->owner->owner_name }}</td>
    </tr>
    <tr>
        <th>Vehicle ID</th>
        <td>{{ $vehicle->id }}</td>
    </tr>
    <tr>
        <th>Make</th>
        <td>{{ $vehicle->make }}</td>
    </tr>
    <tr>
        <th>Model</th>
        <td>{{ $vehicle->model }}</td>
    </tr>
    <!-- Add more rows for additional vehicle and invoice details as needed -->
</table>
</body>
</html>
