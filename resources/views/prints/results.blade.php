<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نتائج التحاليل - {{ $labOrder->order_number }}</title>
    <style>
        @charset "UTF-8";
        * {
            font-family: 'DejaVu Sans', sans-serif;
            unicode-bidi: embed;
        }
        body {
            direction: rtl;
            text-align: right;
            padding: 20px;
            font-family: 'DejaVu Sans', sans-serif;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .patient-info {
            margin-bottom: 20px;
        }
        .patient-info table {
            width: 100%;
        }
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .results-table th,
        .results-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: right;
        }
        .results-table th {
            background-color: #f0f0f0;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
        }
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>معمل التحاليل الطبية</h1>
        <p>نتائج التحاليل</p>
    </div>

    <div class="patient-info">
        <table>
            <tr>
                <td><strong>رقم الطلب:</strong> {{ $labOrder->order_number }}</td>
                <td><strong>التاريخ:</strong> {{ $labOrder->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            <tr>
                <td><strong>اسم المريض:</strong> {{ $labOrder->patient->full_name }}</td>
                <td><strong>العمر:</strong> {{ $labOrder->patient->age ?? 'غير محدد' }}</td>
            </tr>
            <tr>
                <td><strong>الجنس:</strong> {{ $labOrder->patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</td>
                <td><strong>الدكتور:</strong> {{ $labOrder->doctor?->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <table class="results-table">
        <thead>
            <tr>
                <th>التحليل</th>
                <th>النتيجة</th>
                <th>الوحدة</th>
                <th>المدى الطبيعي</th>
                <th>Flag</th>
            </tr>
        </thead>
        <tbody>
            @foreach($labOrder->results as $result)
            <tr>
                <td>{{ $result->labOrderTest->test->name_ar }}</td>
                <td>{{ $result->result_value }}</td>
                <td>{{ $result->unit }}</td>
                <td>{{ $result->normal_range }}</td>
                <td>
                    @if($result->flag == 'high')
                        ↑ مرتفع
                    @elseif($result->flag == 'low')
                        ↓ منخفض
                    @elseif($result->flag == 'critical')
                        ✖ حرج
                    @else
                        طبيعي
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($labOrder->validation?->medical_notes)
    <div style="margin-top: 20px;">
        <strong>ملاحظات طبية:</strong>
        <p>{{ $labOrder->validation->medical_notes }}</p>
    </div>
    @endif

    <div class="footer">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div class="qr-code" style="text-align: center;">
                <p style="margin-bottom: 10px; font-weight: bold;">QR Code للنتيجة الرقمية</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('prints.results', $labOrder)) }}" 
                     alt="QR Code" 
                     style="border: 2px solid #000; padding: 5px;">
                <p style="margin-top: 5px; font-size: 10px;">{{ $labOrder->order_number }}</p>
            </div>
            <div class="signature" style="flex: 1;">
                <div style="text-align: center; margin: 0 20px;">
                    <p>توقيع الفني</p>
                    <p>_________________</p>
                </div>
                <div style="text-align: center; margin: 0 20px;">
                    <p>توقيع الدكتور</p>
                    <p>_________________</p>
                </div>
                <div style="text-align: center; margin: 0 20px;">
                    <p>ختم المعمل</p>
                    <p>_________________</p>
                </div>
            </div>
        </div>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" class="btn btn-primary" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; margin: 0 5px;">🖨️ طباعة</button>
        <a href="{{ route('prints.pdf', $labOrder) }}" class="btn btn-danger" style="padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 6px; margin: 0 5px; display: inline-block;">📄 حفظ PDF</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="padding: 10px 20px; background: #6b7280; color: white; text-decoration: none; border-radius: 6px; margin: 0 5px; display: inline-block;">رجوع</a>
    </div>
</body>
</html>

