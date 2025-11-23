@extends('layouts.app')

@section('title', 'طلبات التحاليل')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">طلبات التحاليل</h2>
    </div>

    @if($orders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>المريض</th>
                <th>التاريخ</th>
                <th>الحالة</th>
                <th>الإجمالي</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->patient->full_name }}</td>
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
                <td>{{ number_format($order->total, 2) }} جنيه</td>
                <td>
                    <a href="{{ route('lab-orders.show', $order) }}" class="btn btn-info btn-sm">عرض</a>
                    @if($order->status == 'validated')
                    <a href="{{ route('prints.results', $order) }}" class="btn btn-primary btn-sm">طباعة</a>
                    @endif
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
        <p>لا توجد طلبات</p>
    </div>
    @endif
</div>
@endsection

