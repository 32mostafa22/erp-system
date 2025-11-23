@extends('layouts.app')

@section('title', 'تسجيل مريض جديد')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">تسجيل مريض جديد</h2>
    </div>

    <form method="POST" action="{{ route('patients.store') }}" id="patientForm">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="full_name">الاسم الكامل *</label>
                <input type="text" 
                       id="full_name" 
                       name="full_name" 
                       value="{{ old('full_name') }}" 
                       required
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="gender">الجنس *</label>
                <select id="gender" name="gender" required class="form-control">
                    <option value="">اختر الجنس</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="birth_date">تاريخ الميلاد</label>
                <input type="date" 
                       id="birth_date" 
                       name="birth_date" 
                       value="{{ old('birth_date') }}"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="age">العمر</label>
                <input type="number" 
                       id="age" 
                       name="age" 
                       value="{{ old('age') }}"
                       min="0" 
                       max="150"
                       class="form-control">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="mobile">رقم الموبايل</label>
                <input type="text" 
                       id="mobile" 
                       name="mobile" 
                       value="{{ old('mobile') }}"
                       class="form-control">
            </div>

            <div class="form-group">
                <label for="national_id">الرقم القومي</label>
                <input type="text" 
                       id="national_id" 
                       name="national_id" 
                       value="{{ old('national_id') }}"
                       class="form-control">
                <small class="form-text">سيتم التحقق من التكرار تلقائياً</small>
            </div>
        </div>

        <div class="form-group">
            <label for="address">العنوان</label>
            <textarea id="address" 
                      name="address" 
                      rows="3"
                      class="form-control">{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label for="medical_notes">ملاحظات طبية</label>
            <textarea id="medical_notes" 
                      name="medical_notes" 
                      rows="4"
                      placeholder="حساسية، أمراض مزمنة، أدوية حالية..."
                      class="form-control">{{ old('medical_notes') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <button type="reset" class="btn btn-secondary">مسح البيانات</button>
            <a href="{{ route('patients.search') }}" class="btn btn-info">البحث عن مريض</a>
        </div>
    </form>
</div>

@push('styles')
<style>
.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
}

.form-text {
    display: block;
    margin-top: 5px;
    color: var(--secondary-color);
    font-size: 12px;
}

.btn-secondary {
    background-color: var(--secondary-color);
    color: white;
}

.btn-secondary:hover {
    background-color: #475569;
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('birth_date').addEventListener('change', function() {
    const birthDate = new Date(this.value);
    const today = new Date();
    const age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    if (age >= 0 && age <= 150) {
        document.getElementById('age').value = age;
    }
});

// Duplicate check
const nationalIdInput = document.getElementById('national_id');
const mobileInput = document.getElementById('mobile');

function checkDuplicate() {
    const nationalId = nationalIdInput.value;
    const mobile = mobileInput.value;
    
    if (!nationalId && !mobile) return;
    
    fetch('{{ route("patients.duplicate-check") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ national_id: nationalId, mobile: mobile })
    })
    .then(response => response.json())
    .then(data => {
        if (data.exists) {
            alert('تحذير: يوجد مريض مسجل بنفس البيانات!\nرقم المريض: ' + data.patient.patient_id + '\nالاسم: ' + data.patient.full_name);
        }
    });
}

nationalIdInput.addEventListener('blur', checkDuplicate);
mobileInput.addEventListener('blur', checkDuplicate);
</script>
@endpush
@endsection

