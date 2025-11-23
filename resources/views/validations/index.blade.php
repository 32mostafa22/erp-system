@extends('layouts.app')

@section('title', 'اعتماد النتائج')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">اعتماد النتائج</h2>
    </div>

    @if($orders->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>المريض</th>
                <th>الدكتور</th>
                <th>عدد التحاليل</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->patient->full_name }}</td>
                <td>{{ $order->doctor?->name ?? '-' }}</td>
                <td>{{ $order->results->count() }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('validations.show', $order) }}" class="btn btn-info btn-sm">عرض والاعتماد</a>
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
        <p>لا توجد نتائج في انتظار الاعتماد</p>
    </div>
    @endif
</div>
@endsection

