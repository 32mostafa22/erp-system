@extends('layouts.app')

@section('title', 'بيانات المريض')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">بيانات المريض</h2>
    </div>

    <div class="patient-info">
        <div class="info-row">
            <div class="info-label">رقم المريض:</div>
            <div class="info-value">{{ $patient->patient_id }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">الاسم الكامل:</div>
            <div class="info-value">{{ $patient->full_name }}</div>
        </div>

        <div class="info-row">
            <div class="info-label">الجنس:</div>
            <div class="info-value">{{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</div>
        </div>

        @if($patient->birth_date)
        <div class="info-row">
            <div class="info-label">تاريخ الميلاد:</div>
            <div class="info-value">{{ $patient->birth_date->format('Y-m-d') }}</div>
        </div>
        @endif

        @if($patient->age)
        <div class="info-row">
            <div class="info-label">العمر:</div>
            <div class="info-value">{{ $patient->age }} سنة</div>
        </div>
        @endif

        @if($patient->mobile)
        <div class="info-row">
            <div class="info-label">رقم الموبايل:</div>
            <div class="info-value">{{ $patient->mobile }}</div>
        </div>
        @endif

        @if($patient->address)
        <div class="info-row">
            <div class="info-label">العنوان:</div>
            <div class="info-value">{{ $patient->address }}</div>
        </div>
        @endif

        @if($patient->national_id)
        <div class="info-row">
            <div class="info-label">الرقم القومي:</div>
            <div class="info-value">{{ $patient->national_id }}</div>
        </div>
        @endif

        @if($patient->medical_notes)
        <div class="info-row">
            <div class="info-label">ملاحظات طبية:</div>
            <div class="info-value">{{ $patient->medical_notes }}</div>
        </div>
        @endif
    </div>

    <div class="form-actions">
        <a href="{{ route('lab-orders.create', ['patient_id' => $patient->id]) }}" class="btn btn-success">طلب تحليل جديد</a>
        <a href="{{ route('patients.search') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>

@if($patient->labOrders->count() > 0)
<div class="card">
    <div class="card-header">
        <h2 class="card-title">سجل الزيارات السابقة</h2>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>التاريخ</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patient->labOrders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    @if($order->status == 'pending')
                        <span class="badge badge-warning">قيد الانتظار</span>
                    @elseif($order->status == 'completed')
                        <span class="badge badge-success">مكتمل</span>
                    @elseif($order->status == 'validated')
                        <span class="badge badge-info">معتمد</span>
                    @else
                        <span class="badge">{{ $order->status }}</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('lab-orders.show', $order) }}" class="btn btn-info btn-sm">عرض</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

@push('styles')
<style>
.patient-info {
    display: grid;
    gap: 15px;
    margin-bottom: 30px;
}

.info-row {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 20px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-color);
}

.info-label {
    font-weight: 600;
    color: var(--secondary-color);
}

.info-value {
    color: var(--text-color);
}
</style>
@endpush
@endsection

