@extends('layouts.app')

@section('title', 'إدخال النتائج')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">إدخال النتائج - {{ $labOrder->order_number }}</h2>
        <p>المريض: {{ $labOrder->patient->full_name }}</p>
    </div>

    <form method="POST" action="{{ route('results.store') }}" id="resultsForm">
        @csrf
        <input type="hidden" name="lab_order_id" value="{{ $labOrder->id }}">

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
                @foreach($labOrder->tests as $orderTest)
                <tr>
                    <td>
                        <strong>{{ $orderTest->test->name_ar }}</strong>
                        <br>
                        <small>نوع العينة: {{ $orderTest->test->sample_type }}</small>
                    </td>
                    <td>
                        <input type="text" 
                               name="results[{{ $orderTest->id }}][result_value]" 
                               value="{{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->result_value }}"
                               required
                               class="form-control result-value"
                               data-test-id="{{ $orderTest->id }}"
                               data-normal-range="{{ $orderTest->test->normal_range }}"
                               onchange="calculateFlag({{ $orderTest->id }})">
                        <input type="hidden" name="results[{{ $orderTest->id }}][lab_order_test_id]" value="{{ $orderTest->id }}">
                    </td>
                    <td>
                        <input type="text" 
                               name="results[{{ $orderTest->id }}][unit]" 
                               value="{{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->unit ?? $orderTest->test->unit }}"
                               class="form-control">
                    </td>
                    <td>
                        <input type="text" 
                               name="results[{{ $orderTest->id }}][normal_range]" 
                               value="{{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->normal_range ?? $orderTest->test->normal_range }}"
                               class="form-control">
                    </td>
                    <td>
                        <select name="results[{{ $orderTest->id }}][flag]" 
                                id="flag_{{ $orderTest->id }}"
                                class="form-control flag-select">
                            <option value="normal" {{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->flag == 'normal' ? 'selected' : '' }}>طبيعي</option>
                            <option value="high" {{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->flag == 'high' ? 'selected' : '' }}>↑ مرتفع</option>
                            <option value="low" {{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->flag == 'low' ? 'selected' : '' }}>↓ منخفض</option>
                            <option value="critical" {{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->flag == 'critical' ? 'selected' : '' }}>✖ حرج</option>
                        </select>
                    </td>
                    <td>
                        <textarea name="results[{{ $orderTest->id }}][notes]" 
                                  rows="2"
                                  class="form-control">{{ $labOrder->results->where('lab_order_test_id', $orderTest->id)->first()?->notes }}</textarea>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">حفظ النتائج</button>
            <a href="{{ route('results.entry') }}" class="btn btn-secondary">رجوع</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function calculateFlag(testId) {
    const input = document.querySelector(`input[data-test-id="${testId}"]`);
    const select = document.getElementById(`flag_${testId}`);
    const value = parseFloat(input.value);
    const normalRange = input.getAttribute('data-normal-range');
    
    if (!value || !normalRange) {
        return;
    }
    
    let flag = 'normal';
    
    // معالجة المدى الطبيعي (مثال: "70-99" أو "< 140")
    const range = normalRange.trim();
    
    // حالة المدى العادي (مثال: "70-99" أو "70 – 99")
    const rangeMatch = range.match(/(\d+(?:\.\d+)?)\s*[-–]\s*(\d+(?:\.\d+)?)/);
    if (rangeMatch) {
        const min = parseFloat(rangeMatch[1]);
        const max = parseFloat(rangeMatch[2]);
        
        if (value < min) {
            flag = (value < min * 0.5) ? 'critical' : 'low';
        } else if (value > max) {
            flag = (value > max * 2) ? 'critical' : 'high';
        }
    }
    // حالة أقل من (مثال: "< 140")
    else if (range.match(/<\s*(\d+(?:\.\d+)?)/)) {
        const max = parseFloat(range.match(/<\s*(\d+(?:\.\d+)?)/)[1]);
        if (value > max) {
            flag = (value > max * 1.5) ? 'critical' : 'high';
        }
    }
    // حالة أكبر من (مثال: "> 40")
    else if (range.match(/>\s*(\d+(?:\.\d+)?)/)) {
        const min = parseFloat(range.match(/>\s*(\d+(?:\.\d+)?)/)[1]);
        if (value < min) {
            flag = (value < min * 0.5) ? 'critical' : 'low';
        }
    }
    
    // تحديث القيمة المختارة
    select.value = flag;
    
    // تغيير لون الحقل حسب Flag
    select.className = 'form-control flag-select';
    if (flag === 'high') {
        select.classList.add('flag-high');
    } else if (flag === 'low') {
        select.classList.add('flag-low');
    } else if (flag === 'critical') {
        select.classList.add('flag-critical');
    } else {
        select.classList.add('flag-normal');
    }
}
</script>

@push('styles')
<style>
.flag-select.flag-high {
    background-color: #fef3c7;
    color: #92400e;
    font-weight: bold;
}

.flag-select.flag-low {
    background-color: #dbeafe;
    color: #1e40af;
    font-weight: bold;
}

.flag-select.flag-critical {
    background-color: #fee2e2;
    color: #991b1b;
    font-weight: bold;
}

.flag-select.flag-normal {
    background-color: #d1fae5;
    color: #065f46;
}
</style>
@endpush
@endpush
@endsection

