@extends('layouts.app')

@section('title', 'إدخال النتائج')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">إدخال النتائج</h2>
    </div>

    @if($orders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>المريض</th>
                <th>عدد التحاليل</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->patient->full_name }}</td>
                <td>{{ $order->tests->count() }}</td>
                <td>
                    @if($order->status == 'sample_received')
                        <span class="badge badge-warning">عينة مستلمة</span>
                    @elseif($order->status == 'in_progress')
                        <span class="badge badge-info">قيد التنفيذ</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('results.entry-order', $order) }}" class="btn btn-primary btn-sm">إدخال النتائج</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $orders->links() }}
    </div>
    @else
    <div class="no-results">
        <p>لا توجد طلبات جاهزة لإدخال النتائج</p>
    </div>
    @endif
</div>
@endsection

