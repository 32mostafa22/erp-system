@extends('layouts.app')

@section('title', 'إدارة التحاليل')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">إدارة التحاليل</h2>
        <a href="{{ route('admin.tests.create') }}" class="btn btn-primary">إضافة تحليل جديد</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>الاسم</th>
                <th>الفئة</th>
                <th>نوع العينة</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tests as $test)
            <tr>
                <td>{{ $test->name_ar }}</td>
                <td>{{ $test->category?->name_ar ?? 'غير محدد' }}</td>
                <td>{{ $test->sample_type }}</td>
                <td>{{ number_format($test->price, 2) }} جنيه</td>
                <td>
                    @if($test->is_active)
                        <span class="badge badge-success">نشط</span>
                    @else
                        <span class="badge badge-danger">غير نشط</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.tests.edit', $test) }}" class="btn btn-info btn-sm">تعديل</a>
                    <form action="{{ route('admin.tests.destroy', $test) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $tests->links() }}
    </div>
</div>
@endsection

