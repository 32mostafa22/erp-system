<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Invoice - {{ $labOrder->order_number }}</title>
    <style>
        @charset "UTF-8";
        * {
            font-family: 'DejaVu Sans', Arial, sans-serif;
        }
        body {
            direction: ltr;
            text-align: left;
            padding: 20px;
            font-family: 'DejaVu Sans', Arial, sans-serif;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .invoice-info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .total {
            font-weight: bold;
            font-size: 18px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }
        
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e40af;
        }
        
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Medical Laboratory</h1>
        <h2>Invoice / Receipt</h2>
    </div>

    <div class="invoice-info">
        <p><strong>Order Number:</strong> {{ $labOrder->order_number }}</p>
        <p><strong>Date:</strong> {{ $labOrder->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Patient:</strong> {{ $labOrder->patient->full_name }}</p>
        @if($labOrder->doctor)
        <p><strong>Doctor:</strong> {{ $labOrder->doctor->name }}</p>
        @endif
        @if($labOrder->company)
        <p><strong>Company:</strong> {{ $labOrder->company->name }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Test Name</th>
                <th>Price (EGP)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($labOrder->tests as $test)
            <tr>
                <td>{{ $test->test->name_en ?? $test->test->name_ar }}</td>
                <td>{{ number_format($test->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Subtotal</strong></td>
                <td>{{ number_format($labOrder->subtotal, 2) }}</td>
            </tr>
            @if($labOrder->doctor_discount > 0)
            <tr>
                <td><strong>Doctor Discount</strong></td>
                <td>-{{ number_format($labOrder->doctor_discount, 2) }}</td>
            </tr>
            @endif
            @if($labOrder->company_discount > 0)
            <tr>
                <td><strong>Company Discount</strong></td>
                <td>-{{ number_format($labOrder->company_discount, 2) }}</td>
            </tr>
            @endif
            <tr class="total">
                <td><strong>Total</strong></td>
                <td>{{ number_format($labOrder->total, 2) }} EGP</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px;">
        <p><strong>Payment Method:</strong> 
            @if($labOrder->payment_method == 'cash')
                Cash
            @elseif($labOrder->payment_method == 'visa')
                Visa / Card
            @elseif($labOrder->payment_method == 'company')
                Company Account
            @elseif($labOrder->payment_method == 'doctor_credit')
                Doctor Credit
            @else
                Other
            @endif
        </p>
        @if($labOrder->notes)
        <p><strong>Notes:</strong> {{ $labOrder->notes }}</p>
        @endif
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" class="btn btn-primary" style="padding: 12px 24px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; margin: 0 10px;">🖨️ Print</button>
        <a href="{{ route('lab-orders.show', $labOrder) }}" style="padding: 12px 24px; background: #6b7280; color: white; text-decoration: none; border-radius: 8px; font-size: 16px; font-weight: 600; display: inline-block; margin: 0 10px;">Back</a>
        @if(session('success'))
        <div style="margin-top: 15px; padding: 12px; background: #d1fae5; color: #065f46; border-radius: 8px; border-right: 4px solid #10b981;">
            {{ session('success') }}
        </div>
        @endif
    </div>
</body>
</html>

