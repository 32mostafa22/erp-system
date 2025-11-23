<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طباعة الباركود - {{ $labOrder->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            padding: 20px;
        }
        .barcode-item {
            border: 2px solid #000;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            page-break-inside: avoid;
        }
        .barcode-number {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        .barcode-info {
            margin-top: 10px;
            font-size: 14px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    @foreach($labOrder->tests as $test)
    <div class="barcode-item">
        <div class="barcode-number">*{{ $labOrder->order_number }}-{{ $test->id }}*</div>
        <div class="barcode-info">
            <p><strong>المريض:</strong> {{ $labOrder->patient->full_name }}</p>
            <p><strong>التحليل:</strong> {{ $test->test->name_ar }}</p>
            <p><strong>نوع العينة:</strong> {{ $test->test->sample_type }}</p>
            <p><strong>رقم الطلب:</strong> {{ $labOrder->order_number }}</p>
        </div>
    </div>
    @endforeach

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
        <a href="{{ route('lab-orders.show', $labOrder) }}" class="btn btn-secondary">رجوع</a>
    </div>
</body>
</html>

