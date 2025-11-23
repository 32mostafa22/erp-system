<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>التقرير اليومي - {{ $stats['date'] }}</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>معمل التحاليل الطبية</h1>
        <h2>التقرير اليومي - {{ $stats['date'] }}</h2>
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

    <h3>التحاليل حسب الفئة</h3>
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
</body>
</html>

