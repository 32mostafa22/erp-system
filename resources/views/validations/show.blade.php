@extends('layouts.app')

@section('title', 'اعتماد النتائج')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">اعتماد النتائج - {{ $labOrder->order_number }}</h2>
        <p>المريض: {{ $labOrder->patient->full_name }}</p>
    </div>

    <div class="results-table">
        <table class="table">
            <thead>
                <tr>
                    <th>التحليل</th>
                    <th>النتيجة</th>
                    <th>الوحدة</th>
                    <th>المدى الطبيعي</th>
                    <th>Flag</th>
                    <th>ملاحظات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($labOrder->results as $result)
                <tr>
                    <td><strong>{{ $result->labOrderTest->test->name_ar }}</strong></td>
                    <td>{{ $result->result_value }}</td>
                    <td>{{ $result->unit }}</td>
                    <td>{{ $result->normal_range }}</td>
                    <td>
                        @if($result->flag == 'high')
                            <span class="badge badge-danger">↑ مرتفع</span>
                        @elseif($result->flag == 'low')
                            <span class="badge badge-warning">↓ منخفض</span>
                        @elseif($result->flag == 'critical')
                            <span class="badge badge-danger">✖ حرج</span>
                        @else
                            <span class="badge badge-success">طبيعي</span>
                        @endif
                    </td>
                    <td>{{ $result->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('validations.approve', $labOrder) }}" style="margin-top: 30px;">
        @csrf
        <div class="form-group">
            <label for="medical_notes">ملاحظات طبية</label>
            <textarea id="medical_notes" name="medical_notes" rows="4" class="form-control"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">اعتماد النتائج</button>
            <button type="button" onclick="sendBack()" class="btn btn-warning">إرجاع للتعديل</button>
            <a href="{{ route('validations.index') }}" class="btn btn-secondary">رجوع</a>
        </div>
    </form>

    <form id="sendBackForm" method="POST" action="{{ route('validations.send-back', $labOrder) }}" style="display: none;">
        @csrf
        <input type="hidden" name="medical_notes" id="sendBackNotes">
    </form>
</div>

@push('scripts')
<script>
function sendBack() {
    const notes = prompt('يرجى إدخال سبب الإرجاع:');
    if (notes) {
        document.getElementById('sendBackNotes').value = notes;
        document.getElementById('sendBackForm').submit();
    }
}
</script>
@endpush
@endsection

