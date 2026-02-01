<!DOCTYPE html>
<html>
<head>
    <title>Final Bill</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;               /* budget: small font */
            color: #000;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #000;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        .logo {
            width: 150px;                   /* small logo */
        }

        .header-text {
            flex: 1;
            text-align: center;
        }

        h2, h4 {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th, td {
            border: 1px solid #000;        /* thin border = less ink */
            padding: 4px;
        }

        th {
            background: #f5f5f5;           /* light gray */
        }

        .no-border td {
            border: none;
            padding: 2px 4px;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        @media print {
            body { margin: 5mm; }           /* reduce margins */
            button { display: none; }
        }
    </style>
</head>

<body onload="window.print()">

<!-- HEADER WITH LOGO -->
<div class="header">
    <img src="https://fixbudgethealthcare.com/public/logo.jpeg" class="logo" alt="Hospital Logo">

    <div class="header-text">
        <h2>{{ $patient->hospital_name }}</h2>
        <div><b>FINAL BILL</b></div>
    </div>
</div>

<!-- PATIENT DETAILS -->
<table class="no-border">
    <tr>
        <td><b>Patient:</b> {{ $patient->patient_name }}</td>
        <td><b>Doctor:</b> {{ $patient->doctor_name }}</td>
    </tr>
    <tr>
        <td><b>Date:</b> {{ now()->format('d M Y') }}</td>
        <td><b>Bill No:</b> {{ $patient->id }}</td>
    </tr>
</table>

<!-- PACKAGE DETAILS -->
<h4>Package Details</h4>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Package</th>
            <th>Description</th>
            <th class="text-right">Amount (₹)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($billing_list as $i => $bill)
        <tr>
            <td style="text-align: center;">{{ $i + 1 }}</td>
            <td>{{ $bill->package_name }}</td>
            <td>{{ $bill->package_description }}</td>
            <td class="text-right">{{ number_format($bill->amount, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- RECEIPTS -->
<h4>Receipts</h4>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Mode</th>
            <th>Type</th>
            <th class="text-right">Amount (₹)</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($receipts as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ ucfirst($r->mode) }}</td>
            <td>{{ ucfirst($r->type) }}</td>
            <td class="text-right">{{ number_format($r->amount, 2) }}</td>
            <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- SUMMARY -->
<h4>Summary</h4>
<table>
    <tr>
        <th>Total Fees</th>
        <td class="text-right">₹ {{ number_format($total_fees, 2) }}</td>
    </tr>
    <tr>
        <th>Total Paid</th>
        <td class="text-right">₹ {{ number_format($total_receipt, 2) }}</td>
    </tr>
    <tr>
        <th>Balance</th>
        <td class="text-right">₹ {{ number_format($balance, 2) }}</td>
    </tr>
</table>

<p class="text-center" style="margin-top:10px;">
    <b>Thank You</b>
</p>

</body>
</html>
