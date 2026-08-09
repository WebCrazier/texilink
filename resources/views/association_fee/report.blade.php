<!DOCTYPE html>
<html>
<head>
    <title>Association Fee Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Association Fee Report</h1>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Association</th>
                <th>Fee Type</th>
                <th>Amount</th>
                <th>Payment Frequency</th>
                <th>Start Date</th>
                <th>Last Generated Date</th>
                <th>Payment Status</th>
                <th>Paid At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($associationFees as $associationFee)
                <tr>
                    <td>{{ $associationFee->id }}</td>
                    <td>{{ $associationFee->association->name }}</td>
                    <td>{{ $associationFee->feeType->name }}</td>
                    <td>{{ $associationFee->amount }}</td>
                    <td>{{ ucfirst($associationFee->payment_frequency) }}</td>
                    <td>{{ \Carbon\Carbon::parse($associationFee->start_date)->format('Y-m-d') }}</td>
                    <td>{{ $associationFee->last_generated_date ? \Carbon\Carbon::parse($associationFee->last_generated_date)->format('Y-m-d') : '-' }}</td>
                    <td>{{ ucfirst($associationFee->payment_status) }}</td>
                    <td>{{ $associationFee->paid_at ? \Carbon\Carbon::parse($associationFee->paid_at)->format('Y-m-d H:i:s') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
