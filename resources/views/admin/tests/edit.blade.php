@extends('layouts.app')

@section('title', 'تعديل تحليل')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">تعديل تحليل: {{ $test->name_ar }}</h2>
    </div>

    <form action="{{ route('admin.tests.update', $test) }}" method="POST" class="card-body">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="test_category_id">الفئة <span class="text-danger">*</span></label>
                <select name="test_category_id" id="test_category_id" class="form-control @error('test_category_id') is-invalid @enderror" required>
                    <option value="">اختر الفئة</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('test_category_id', $test->test_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name_ar }}
                        </option>
                    @endforeach
                </select>
                @error('test_category_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label for="name_ar">الاسم بالعربية <span class="text-danger">*</span></label>
                <input type="text" name="name_ar" id="name_ar" class="form-control @error('name_ar') is-invalid @enderror" 
                       value="{{ old('name_ar', $test->name_ar) }}" required>
                @error('name_ar')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="name_en">الاسم بالإنجليزية</label>
                <input type="text" name="name_en" id="name_en" class="form-control @error('name_en') is-invalid @enderror" 
                       value="{{ old('name_en', $test->name_en) }}">
                @error('name_en')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label for="sample_type">نوع العينة <span class="text-danger">*</span></label>
                <select name="sample_type" id="sample_type" class="form-control @error('sample_type') is-invalid @enderror" required>
                    <option value="Serum" {{ old('sample_type', $test->sample_type) == 'Serum' ? 'selected' : '' }}>مصل (Serum)</option>
                    <option value="EDTA" {{ old('sample_type', $test->sample_type) == 'EDTA' ? 'selected' : '' }}>دم كامل (EDTA)</option>
                    <option value="Urine" {{ old('sample_type', $test->sample_type) == 'Urine' ? 'selected' : '' }}>بول (Urine)</option>
                    <option value="Stool" {{ old('sample_type', $test->sample_type) == 'Stool' ? 'selected' : '' }}>براز (Stool)</option>
                    <option value="Other" {{ old('sample_type', $test->sample_type) == 'Other' ? 'selected' : '' }}>أخرى</option>
                </select>
                @error('sample_type')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="requires_fasting">يتطلب صيام</label>
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="requires_fasting" id="requires_fasting" value="1" 
                           {{ old('requires_fasting', $test->requires_fasting) ? 'checked' : '' }} onchange="toggleFastingHours()">
                    <label for="requires_fasting">نعم</label>
                </div>
            </div>

            <div class="form-group col-md-4" id="fasting_hours_group" style="display: {{ old('requires_fasting', $test->requires_fasting) ? 'block' : 'none' }};">
                <label for="fasting_hours">عدد ساعات الصيام</label>
                <input type="number" name="fasting_hours" id="fasting_hours" class="form-control" 
                       value="{{ old('fasting_hours', $test->fasting_hours) }}" min="0" placeholder="مثال: 8">
            </div>

            <div class="form-group col-md-4">
                <label for="preferred_time">الوقت المفضل <span class="text-danger">*</span></label>
                <select name="preferred_time" id="preferred_time" class="form-control @error('preferred_time') is-invalid @enderror" required>
                    <option value="anytime" {{ old('preferred_time', $test->preferred_time) == 'anytime' ? 'selected' : '' }}>أي وقت</option>
                    <option value="morning" {{ old('preferred_time', $test->preferred_time) == 'morning' ? 'selected' : '' }}>صباحًا</option>
                    <option value="afternoon" {{ old('preferred_time', $test->preferred_time) == 'afternoon' ? 'selected' : '' }}>بعد الظهر</option>
                </select>
                @error('preferred_time')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="unit">الوحدة</label>
                <input type="text" name="unit" id="unit" class="form-control @error('unit') is-invalid @enderror" 
                       value="{{ old('unit', $test->unit) }}" placeholder="مثال: mg/dL, IU/L">
                @error('unit')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-4">
                <label for="normal_range">المدى الطبيعي</label>
                <input type="text" name="normal_range" id="normal_range" class="form-control @error('normal_range') is-invalid @enderror" 
                       value="{{ old('normal_range', $test->normal_range) }}" placeholder="مثال: 70-99">
                @error('normal_range')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-4">
                <label for="price">السعر <span class="text-danger">*</span></label>
                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" 
                       value="{{ old('price', $test->price) }}" step="0.01" min="0" required>
                @error('price')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="notes">ملاحظات طبية</label>
            <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                      rows="3" placeholder="ملاحظات مهمة للتحليل">{{ old('notes', $test->notes) }}</textarea>
            @error('notes')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="is_active">الحالة</label>
            <div class="checkbox-wrapper">
                <input type="checkbox" name="is_active" id="is_active" value="1" 
                       {{ old('is_active', $test->is_active) ? 'checked' : '' }}>
                <label for="is_active">نشط</label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('admin.tests.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function toggleFastingHours() {
    const requiresFasting = document.getElementById('requires_fasting').checked;
    const fastingHoursGroup = document.getElementById('fasting_hours_group');
    if (requiresFasting) {
        fastingHoursGroup.style.display = 'block';
    } else {
        fastingHoursGroup.style.display = 'none';
        document.getElementById('fasting_hours').value = '';
    }
}
</script>
@endpush
@endsection


