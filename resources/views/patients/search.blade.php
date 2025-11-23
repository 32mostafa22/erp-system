@extends('layouts.app')

@section('title', 'البحث عن مريض')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">البحث عن مريض</h2>
    </div>

    <form method="GET" action="{{ route('patients.search') }}" class="search-form">
        <div class="form-group">
            <input type="text" 
                   name="q" 
                   value="{{ $query }}" 
                   placeholder="ابحث بالاسم، رقم الموبايل، Patient ID، أو الرقم القومي..."
                   class="form-control search-input">
        </div>
        <button type="submit" class="btn btn-primary">بحث</button>
    </form>

    @if($patients->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>رقم المريض</th>
                <th>الاسم</th>
                <th>العمر</th>
                <th>الجنس</th>
                <th>رقم الموبايل</th>
                <th>عدد الزيارات</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $patient)
            <tr>
                <td>{{ $patient->patient_id }}</td>
                <td>{{ $patient->full_name }}</td>
                <td>{{ $patient->age ?? 'غير محدد' }}</td>
                <td>{{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}</td>
                <td>{{ $patient->mobile ?? '-' }}</td>
                <td>{{ $patient->previous_visits_count }}</td>
                <td>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-info btn-sm">عرض</a>
                    <a href="{{ route('lab-orders.create', ['patient_id' => $patient->id]) }}" class="btn btn-success btn-sm">طلب تحليل جديد</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $patients->links() }}
    </div>
    @elseif($query)
    <div class="no-results">
        <p>لا توجد نتائج للبحث: "{{ $query }}"</p>
    </div>
    @else
    <div class="no-results">
        <p>ابدأ البحث عن مريض</p>
    </div>
    @endif
</div>

@push('styles')
<style>
.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

.search-input {
    flex: 1;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 14px;
}

.no-results {
    text-align: center;
    padding: 40px;
    color: var(--secondary-color);
}

.pagination {
    margin-top: 20px;
    display: flex;
    justify-content: center;
}
</style>
@endpush
@endsection

