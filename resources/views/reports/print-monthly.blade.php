<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقرير الشهري - {{ $stats['date'] }}</title>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 20px;
            }
        }
        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            direction: rtl;
            text-align: right;
            padding: 20px;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #000;
        }
        .header h2 {
            margin: 10px 0 0 0;
            font-size: 18px;
            color: #333;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .stats-table th,
        .stats-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: right;
        }
        .stats-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .print-buttons {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .btn {
            padding: 12px 24px;
            margin: 0 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="no-print print-buttons">
        <button onclick="window.print()" class="btn btn-primary">🖨️ طباعة / حفظ PDF</button>
        <a href="{{ route('reports.monthly') }}" class="btn btn-secondary">رجوع</a>
    </div>

    <div class="header">
        <h1>معمل التحاليل الطبية</h1>
        <h2>التقرير الشهري - {{ $stats['date'] }}</h2>
    </div>

    <table class="stats-table">
        <tr>
            <th>البيان</th>
            <th>القيمة</th>
        </tr>
        <tr>
            <td>إجمالي الطلبات</td>
            <td>{{ $stats['total_orders'] }}</td>
        </tr>
        <tr>
            <td>الطلبات المكتملة</td>
            <td>{{ $stats['completed_orders'] }}</td>
        </tr>
        @if(isset($stats['total_revenue']))
        <tr>
            <td>إجمالي الإيرادات</td>
            <td>{{ number_format($stats['total_revenue'], 2) }} جنيه</td>
        </tr>
        @endif
    </table>

    <h3 style="margin-top: 30px;">التحاليل حسب الفئة</h3>
    <table class="stats-table">
        <tr>
            <th>الفئة</th>
            <th>العدد</th>
        </tr>
        @foreach($stats['tests_by_category'] as $item)
        <tr>
            <td>{{ $item->name_ar }}</td>
            <td>{{ $item->count }}</td>
        </tr>
        @endforeach
    </table>

    <script>
        // Auto print option (optional - can be removed if not needed)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // };
    </script>
</body>
</html>


