@extends('layouts.app')

@section('title', 'حسابات الأطباء')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">حسابات الأطباء</h2>
    </div>

    @if($doctors->isEmpty())
        <div class="card-body">
            <p class="text-muted">لا توجد أطباء مسجلين</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>اسم الدكتور</th>
                        <th>التخصص</th>
                        <th>عدد الحالات</th>
                        <th>إجمالي المبلغ</th>
                        <th>نسبة الدكتور</th>
                        <th>المستحقات</th>
                        <th>المدفوع</th>
                        <th>المتبقي</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($doctors as $doctor)
                    <tr>
                        <td><strong>{{ $doctor->name }}</strong></td>
                        <td>{{ $doctor->specialization ?? 'غير محدد' }}</td>
                        <td>{{ $doctor->total_orders_count }}</td>
                        <td>{{ number_format($doctor->total_amount, 2) }} جنيه</td>
                        <td>{{ number_format($doctor->commission_percentage, 2) }}%</td>
                        <td><strong class="text-primary">{{ number_format($doctor->commission_amount, 2) }} جنيه</strong></td>
                        <td><span class="text-success">{{ number_format($doctor->paid_amount, 2) }} جنيه</span></td>
                        <td>
                            <strong class="{{ $doctor->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($doctor->remaining_amount, 2) }} جنيه
                            </strong>
                        </td>
                        <td>
                            <a href="{{ route('accounting.payments') }}?doctor_id={{ $doctor->id }}" class="btn btn-info btn-sm">عرض المدفوعات</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td colspan="5" style="text-align: left;">الإجمالي:</td>
                        <td>{{ number_format($doctors->sum('commission_amount'), 2) }} جنيه</td>
                        <td>{{ number_format($doctors->sum('paid_amount'), 2) }} جنيه</td>
                        <td>{{ number_format($doctors->sum('remaining_amount'), 2) }} جنيه</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif

    <div class="card-footer">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>
@endsection

