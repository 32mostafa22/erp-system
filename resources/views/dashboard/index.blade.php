@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="dashboard">
    <div class="dashboard-header">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
            <div>
                <h1>لوحة التحكم الرئيسية</h1>
                <p class="welcome-text">مرحباً {{ auth()->user()->name }} - {{ now()->format('Y-m-d H:i') }}</p>
            </div>
            <div class="lab-logo" style="text-align: center;">
                <div style="width: 120px; height: 120px; border: 2px solid #3b82f6; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: bold; font-size: 14px; padding: 10px;">
                    <div>
                        <div style="font-size: 24px; margin-bottom: 5px;">🔬</div>
                        <div>معمل التحاليل</div>
                        <div style="font-size: 10px; margin-top: 5px;">LAB SYSTEM</div>
                    </div>
                </div>
            </div>
        </div>
        <p class="role-badge">دورك: 
            @if(auth()->user()->isAdmin())
                <span class="badge badge-admin">مدير النظام</span>
            @elseif(auth()->user()->isReception())
                <span class="badge badge-reception">موظف استقبال</span>
            @elseif(auth()->user()->isTechnician())
                <span class="badge badge-technician">فني معمل</span>
            @elseif(auth()->user()->isDoctor())
                <span class="badge badge-doctor">طبيب</span>
            @endif
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-label">عدد المرضى اليوم</div>
            <div class="stat-value">{{ $todayPatients }}</div>
        </div>

        <div class="stat-card success">
            <div class="stat-label">التحاليل الجديدة</div>
            <div class="stat-value">{{ $newOrders }}</div>
        </div>

        <div class="stat-card warning">
            <div class="stat-label">التحاليل تحت التنفيذ</div>
            <div class="stat-value">{{ $inProgressOrders }}</div>
        </div>

        <div class="stat-card danger">
            <div class="stat-label">التحاليل الجاهزة للطباعة</div>
            <div class="stat-value">{{ $readyToPrint }}</div>
        </div>
    </div>

    @if($inventoryWarnings->count() > 0)
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">تحذيرات المخزون</h2>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم العنصر</th>
                    <th>النوع</th>
                    <th>الكمية الحالية</th>
                    <th>الحد الأدنى</th>
                    <th>مستوى التحذير</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inventoryWarnings as $warning)
                <tr>
                    <td>{{ $warning->item_name }}</td>
                    <td>{{ $warning->item_type }}</td>
                    <td>{{ $warning->current_quantity }}</td>
                    <td>{{ $warning->minimum_quantity }}</td>
                    <td>
                        @if($warning->warning_level === 'critical')
                        <span class="badge badge-danger">حرج</span>
                        @else
                        <span class="badge badge-warning">منخفض</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">اختصارات سريعة</h2>
        </div>
        <div class="quick-actions">
            @if(auth()->user()->isReception() || auth()->user()->isAdmin())
            <a href="{{ route('patients.create') }}" class="action-card">
                <div class="action-icon">➕</div>
                <div class="action-title">تسجيل مريض جديد</div>
            </a>

            <a href="{{ route('lab-orders.create') }}" class="action-card">
                <div class="action-icon">📋</div>
                <div class="action-title">طلب تحليل جديد</div>
            </a>
            @endif

            @if(auth()->user()->isTechnician() || auth()->user()->isAdmin())
            <a href="{{ route('results.entry') }}" class="action-card">
                <div class="action-icon">✏️</div>
                <div class="action-title">إدخال النتائج</div>
            </a>

            <a href="{{ route('samples.receive') }}" class="action-card">
                <div class="action-icon">📦</div>
                <div class="action-title">استلام العينات</div>
            </a>
            @endif

            @if(auth()->user()->isDoctor() || auth()->user()->isAdmin())
            <a href="{{ route('validations.index') }}" class="action-card">
                <div class="action-icon">✅</div>
                <div class="action-title">اعتماد النتائج</div>
            </a>
            @endif

            <a href="{{ route('lab-orders.index') }}" class="action-card">
                <div class="action-icon">🖨️</div>
                <div class="action-title">طباعة النتائج</div>
            </a>

            <a href="{{ route('reports.daily') }}" class="action-card">
                <div class="action-icon">📊</div>
                <div class="action-title">التقارير</div>
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.badge-admin {
    background-color: #dc2626;
    color: white;
}

.badge-reception {
    background-color: #3b82f6;
    color: white;
}

.badge-technician {
    background-color: #10b981;
    color: white;
}

.badge-doctor {
    background-color: #8b5cf6;
    color: white;
}

.badge-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

.badge-warning {
    background-color: #fef3c7;
    color: #92400e;
}

.welcome-text {
    color: var(--secondary-color);
    margin: 10px 0;
}

.role-badge {
    margin-top: 10px;
}
</style>
@endpush
@endsection

