@extends('layouts.app')

@section('title', 'المدفوعات')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">سجل المدفوعات</h2>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>المستلم</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>المستلم من</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                <td>
                    @if($payment->payment_type == 'doctor')
                        طبيب
                    @elseif($payment->payment_type == 'company')
                        شركة
                    @else
                        مريض
                    @endif
                </td>
                <td>
                    {{ $payment->doctor?->name ?? $payment->company?->name ?? '-' }}
                </td>
                <td>{{ number_format($payment->amount, 2) }} جنيه</td>
                <td>{{ $payment->payment_method }}</td>
                <td>{{ $payment->receiver->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $payments->links() }}
    </div>
</div>
@endsection

