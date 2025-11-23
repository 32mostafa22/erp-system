@extends('layouts.app')

@section('title', 'تفاصيل الطلب')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">تفاصيل الطلب - {{ $labOrder->order_number }}</h2>
    </div>

    <div class="order-details">
        <div class="info-section">
            <h3>بيانات المريض</h3>
            <p><strong>الاسم:</strong> {{ $labOrder->patient->full_name }}</p>
            <p><strong>رقم المريض:</strong> {{ $labOrder->patient->patient_id }}</p>
        </div>

        <div class="info-section">
            <h3>التحاليل المطلوبة</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>التحليل</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($labOrder->tests as $test)
                    <tr>
                        <td>{{ $test->test->name_ar }}</td>
                        <td>{{ number_format($test->price, 2) }} جنيه</td>
                        <td>
                            @if($test->status == 'pending')
                                <span class="badge badge-warning">قيد الانتظار</span>
                            @elseif($test->status == 'completed')
                                <span class="badge badge-success">مكتمل</span>
                            @else
                                <span class="badge">{{ $test->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="info-section">
            <h3>الفاتورة</h3>
            <div class="invoice-summary">
                <p><strong>المجموع الفرعي:</strong> {{ number_format($labOrder->subtotal, 2) }} جنيه</p>
                <p><strong>خصم الدكتور:</strong> {{ number_format($labOrder->doctor_discount, 2) }} جنيه</p>
                <p><strong>خصم الشركة:</strong> {{ number_format($labOrder->company_discount, 2) }} جنيه</p>
                <p><strong>الإجمالي:</strong> {{ number_format($labOrder->total, 2) }} جنيه</p>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('lab-orders.print-invoice', $labOrder) }}" class="btn btn-success" target="_blank">🖨️ طباعة الإيصال</a>
        @if($labOrder->status == 'validated')
        <a href="{{ route('prints.results', $labOrder) }}" class="btn btn-primary">طباعة النتائج</a>
        @endif
        <a href="{{ route('lab-orders.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>
@endsection

