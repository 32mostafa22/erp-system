@extends('layouts.app')

@section('title', 'حسابات الشركات')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">حسابات الشركات</h2>
    </div>

    @if($companies->isEmpty())
        <div class="card-body">
            <p class="text-muted">لا توجد شركات مسجلة</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>اسم الشركة</th>
                        <th>الشخص المسؤول</th>
                        <th>نوع الدفع</th>
                        <th>عدد الطلبات</th>
                        <th>إجمالي الفواتير</th>
                        <th>المدفوع</th>
                        <th>المتبقي</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                    <tr>
                        <td><strong>{{ $company->name }}</strong></td>
                        <td>{{ $company->contact_person ?? 'غير محدد' }}</td>
                        <td>
                            @if($company->payment_type == 'cash')
                                <span class="badge badge-success">نقدي</span>
                            @else
                                <span class="badge badge-warning">آجل</span>
                            @endif
                        </td>
                        <td>{{ $company->total_orders_count }}</td>
                        <td><strong>{{ number_format($company->total_invoices, 2) }} جنيه</strong></td>
                        <td><span class="text-success">{{ number_format($company->paid_amount, 2) }} جنيه</span></td>
                        <td>
                            <strong class="{{ $company->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($company->remaining_amount, 2) }} جنيه
                            </strong>
                        </td>
                        <td>
                            <a href="{{ route('accounting.payments') }}?company_id={{ $company->id }}" class="btn btn-info btn-sm">عرض المدفوعات</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background: #f8f9fa; font-weight: bold;">
                        <td colspan="4" style="text-align: left;">الإجمالي:</td>
                        <td>{{ number_format($companies->sum('total_invoices'), 2) }} جنيه</td>
                        <td>{{ number_format($companies->sum('paid_amount'), 2) }} جنيه</td>
                        <td>{{ number_format($companies->sum('remaining_amount'), 2) }} جنيه</td>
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

