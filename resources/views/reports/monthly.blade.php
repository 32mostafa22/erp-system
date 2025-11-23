@extends('layouts.app')

@section('title', 'التقارير الشهرية')

@section('content')
@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom: 20px;">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="card-title">التقرير الشهري - {{ now()->format('Y-m') }}</h2>
    </div>

    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-label">إجمالي الطلبات</div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
        </div>
        <div class="stat-card success">
            <div class="stat-label">الطلبات المكتملة</div>
            <div class="stat-value">{{ $stats['completed_orders'] }}</div>
        </div>
        <div class="stat-card info">
            <div class="stat-label">إجمالي الإيرادات</div>
            <div class="stat-value">{{ number_format($stats['total_revenue'], 2) }} جنيه</div>
        </div>
    </div>

    <div class="card" style="margin-top: 30px;">
        <div class="card-header">
            <h3 class="card-title">التحاليل حسب الفئة</h3>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>الفئة</th>
                    <th>العدد</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stats['tests_by_category'] as $item)
                <tr>
                    <td>{{ $item->name_ar }}</td>
                    <td>{{ $item->count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="form-actions">
        <a href="{{ route('reports.export-pdf', ['type' => 'monthly']) }}" class="btn btn-primary">تصدير PDF</a>
        <a href="{{ route('reports.export-excel', ['type' => 'monthly']) }}" class="btn btn-success">تصدير Excel</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>
@endsection

