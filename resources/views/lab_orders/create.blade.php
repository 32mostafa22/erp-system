@extends('layouts.app')

@section('title', 'طلب تحليل جديد')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">طلب تحليل جديد</h2>
    </div>

    <form method="POST" action="{{ route('lab-orders.store') }}" id="labOrderForm">
        @csrf

        <!-- بيانات المريض -->
        <div class="section">
            <h3 class="section-title">بيانات المريض</h3>
            <div class="form-group">
                <label for="patient_search">البحث عن مريض <span class="text-danger">*</span></label>
                <div class="patient-search-container" style="display: flex; gap: 10px; align-items: flex-start;">
                    <div style="flex: 1;">
                        <input type="text" 
                               id="patient_search" 
                               placeholder="ابحث بالاسم أو رقم الموبايل..."
                               class="form-control @error('patient_id') is-invalid @enderror"
                               autocomplete="off">
                        <input type="hidden" id="patient_id" name="patient_id" value="{{ $patient?->id ?? old('patient_id') }}" required>
                        <div id="patient_search_results" style="display: none; position: absolute; z-index: 1000; background: white; border: 1px solid #ddd; border-radius: 5px; max-height: 200px; overflow-y: auto; width: 100%; margin-top: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"></div>
                    </div>
                    <a href="{{ route('patients.search') }}" class="btn btn-info" style="white-space: nowrap;" target="_blank">🔍 بحث متقدم</a>
                </div>
                @error('patient_id')
                    <span class="error-message" style="color: red; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
                @if($patient)
                <div class="selected-patient" id="selected_patient_display" style="margin-top: 10px;">
                    <strong>المريض المحدد:</strong> {{ $patient->full_name }} ({{ $patient->patient_id }})
                    <button type="button" onclick="clearPatient()" style="margin-right: 10px; padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">✕ إلغاء</button>
                </div>
                @else
                <div class="selected-patient" id="selected_patient_display" style="display: none; margin-top: 10px;"></div>
                @endif
                <div id="patient_error" style="color: red; display: none; margin-top: 5px;">يرجى اختيار مريض</div>
            </div>
        </div>

        <!-- الدكتور والشركة -->
        <div class="section">
            <h3 class="section-title">الدكتور والشركة</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="doctor_id">الدكتور المرسل</label>
                    <select id="doctor_id" name="doctor_id" class="form-control">
                        <option value="">اختر الدكتور</option>
                        @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->name }} - {{ $doctor->specialization }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="company_id">الشركة / الكيان</label>
                    <select id="company_id" name="company_id" class="form-control">
                        <option value="">اختر الشركة</option>
                        @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- اختيار التحاليل -->
        <div class="section">
            <h3 class="section-title">اختيار التحاليل <span class="text-danger">*</span></h3>
            @error('tests')
                <div class="error-message" style="color: red; margin-bottom: 10px;">{{ $message }}</div>
            @enderror
            <div id="tests_error" style="color: red; display: none; margin-bottom: 10px;">يرجى اختيار تحليل واحد على الأقل</div>
            
            @foreach($categories as $category)
            <div class="test-category">
                <h4 class="category-title">{{ $category->name_ar }}</h4>
                <div class="tests-grid">
                    @foreach($category->activeTests as $test)
                    <div class="test-card" data-test-id="{{ $test->id }}">
                        <label class="test-checkbox">
                            <input type="checkbox" 
                                   name="tests[]" 
                                   value="{{ $test->id }}"
                                   class="test-checkbox-input">
                            <div class="test-info">
                                <div class="test-name">{{ $test->name_ar }}</div>
                                <div class="test-details">
                                    <small>نوع العينة: {{ $test->sample_type }}</small>
                                    @if($test->requires_fasting)
                                    <small class="fasting-badge">صيام {{ $test->fasting_hours }} ساعة</small>
                                    @endif
                                    <small>الوقت المفضل: {{ $test->preferred_time == 'morning' ? 'صباحًا' : ($test->preferred_time == 'afternoon' ? 'بعد الظهر' : 'أي وقت') }}</small>
                                    <small>المدى الطبيعي: {{ $test->normal_range }}</small>
                                    <small>الوحدة: {{ $test->unit }}</small>
                                    @if($test->notes)
                                    <small class="test-notes">{{ $test->notes }}</small>
                                    @endif
                                    <div class="test-price">السعر: {{ number_format($test->price, 2) }} جنيه</div>
                                </div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <!-- الحساب والفاتورة -->
        <div class="section">
            <h3 class="section-title">الحساب والفاتورة</h3>
            <div class="invoice-summary">
                <div class="summary-row">
                    <span>المجموع الفرعي:</span>
                    <span id="subtotal">0.00</span> جنيه
                </div>
                <div class="summary-row">
                    <span>خصم الدكتور:</span>
                    <span id="doctor_discount">0.00</span> جنيه
                </div>
                <div class="summary-row">
                    <span>خصم الشركة:</span>
                    <span id="company_discount">0.00</span> جنيه
                </div>
                <div class="summary-row total">
                    <span>الإجمالي:</span>
                    <span id="total">0.00</span> جنيه
                </div>
            </div>

            <div class="form-group">
                <label for="payment_method">طريقة الدفع *</label>
                <select id="payment_method" name="payment_method" required class="form-control">
                    <option value="cash">نقدي</option>
                    <option value="visa">فيزا</option>
                    <option value="company">شركة</option>
                    <option value="doctor_credit">دين على الدكتور</option>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">ملاحظات</label>
                <textarea id="notes" name="notes" rows="3" class="form-control"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="saveBtn">💾 حفظ الطلب</button>
            <button type="button" class="btn btn-success" id="savePrintBtn">💾🖨️ حفظ وطباعة الإيصال</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">إلغاء</a>
        </div>
        
        <!-- Hidden input for print_invoice -->
        <input type="hidden" name="print_invoice" id="print_invoice" value="0">
    </form>
</div>

@push('styles')
<style>
.section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid var(--border-color);
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--primary-color);
}

.patient-search-container {
    position: relative;
}

.patient-search-container > div {
    position: relative;
}

#patient_search_results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1000;
    background: white;
    border: 1px solid #ddd;
    border-radius: 5px;
    max-height: 200px;
    overflow-y: auto;
    margin-top: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

#patient_search_results > div > div {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
    transition: background 0.2s;
}

#patient_search_results > div > div:hover {
    background: #f0f0f0;
}

#patient_search_results > div > div:last-child {
    border-bottom: none;
}

.selected-patient {
    margin-top: 10px;
    padding: 10px;
    background: #dbeafe;
    border-radius: 6px;
    color: #1e40af;
}

.test-category {
    margin-bottom: 30px;
}

.category-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    color: var(--text-color);
}

.tests-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
}

.test-card {
    border: 2px solid var(--border-color);
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s;
    cursor: pointer;
}

.test-card:hover {
    border-color: var(--primary-color);
    box-shadow: var(--shadow-md);
}

.test-checkbox {
    display: block;
    cursor: pointer;
    margin: 0;
}

.test-checkbox-input {
    margin-left: 10px;
}

.test-checkbox-input:checked + .test-info {
    color: var(--primary-color);
}

.test-checkbox-input:checked ~ .test-card {
    border-color: var(--primary-color);
    background: #eff6ff;
}

.test-name {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 10px;
}

.test-details {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 13px;
    color: var(--secondary-color);
}

.fasting-badge {
    color: var(--warning-color);
    font-weight: 600;
}

.test-notes {
    font-style: italic;
    color: var(--info-color);
}

.test-price {
    margin-top: 10px;
    font-weight: 600;
    color: var(--primary-color);
    font-size: 14px;
}

.invoice-summary {
    background: var(--bg-color);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--border-color);
}

.summary-row.total {
    font-weight: 700;
    font-size: 18px;
    border-bottom: none;
    border-top: 2px solid var(--primary-color);
    padding-top: 15px;
    margin-top: 10px;
}
</style>
@endpush

@push('scripts')
<script>
const tests = @json($categories->mapWithKeys(function($cat) {
    return $cat->activeTests->mapWithKeys(function($test) {
        return [$test->id => [
            'price' => $test->price,
            'name' => $test->name_ar
        ]];
    });
})->flatten(1));

const doctors = @json($doctors->mapWithKeys(function($doc) {
    return [$doc->id => $doc->commission_percentage];
}));

const companies = @json($companies->mapWithKeys(function($comp) {
    return [$comp->id => $comp->discount_percentage];
}));

function calculateTotal() {
    let subtotal = 0;
    const selectedTests = document.querySelectorAll('input[name="tests[]"]:checked');
    
    selectedTests.forEach(test => {
        const testId = parseInt(test.value);
        if (tests[testId]) {
            subtotal += parseFloat(tests[testId].price);
        }
    });

    const doctorId = document.getElementById('doctor_id').value;
    const companyId = document.getElementById('company_id').value;

    let doctorDiscount = 0;
    let companyDiscount = 0;

    if (doctorId && doctors[doctorId]) {
        doctorDiscount = (subtotal * doctors[doctorId]) / 100;
    }

    if (companyId && companies[companyId]) {
        companyDiscount = (subtotal * companies[companyId]) / 100;
    }

    const total = subtotal - doctorDiscount - companyDiscount;

    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('doctor_discount').textContent = doctorDiscount.toFixed(2);
    document.getElementById('company_discount').textContent = companyDiscount.toFixed(2);
    document.getElementById('total').textContent = total.toFixed(2);
}

document.querySelectorAll('input[name="tests[]"]').forEach(checkbox => {
    checkbox.addEventListener('change', calculateTotal);
});

document.getElementById('doctor_id').addEventListener('change', calculateTotal);
document.getElementById('company_id').addEventListener('change', calculateTotal);

// Form validation function
function validateForm() {
    let isValid = true;
    
    // Check patient_id
    const patientId = document.getElementById('patient_id').value;
    const patientError = document.getElementById('patient_error');
    if (!patientId || patientId === '') {
        patientError.style.display = 'block';
        isValid = false;
    } else {
        patientError.style.display = 'none';
    }
    
    // Check tests
    const selectedTests = document.querySelectorAll('input[name="tests[]"]:checked');
    const testsError = document.getElementById('tests_error');
    if (selectedTests.length === 0) {
        testsError.style.display = 'block';
        isValid = false;
    } else {
        testsError.style.display = 'none';
    }
    
    return isValid;
}

// Handle save and print button
document.getElementById('savePrintBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        // Scroll to first error
        const firstError = document.querySelector('.error-message[style*="display: block"], #patient_error[style*="display: block"], #tests_error[style*="display: block"]');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return;
    }
    
    // Set print_invoice to 1
    document.getElementById('print_invoice').value = '1';
    // Submit the form
    document.getElementById('labOrderForm').submit();
});

// Handle save button
document.getElementById('saveBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    if (!validateForm()) {
        // Scroll to first error
        const firstError = document.querySelector('.error-message[style*="display: block"], #patient_error[style*="display: block"], #tests_error[style*="display: block"]');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return;
    }
    
    document.getElementById('print_invoice').value = '0';
    document.getElementById('labOrderForm').submit();
});

// Also validate on form submit (as backup)
document.getElementById('labOrderForm').addEventListener('submit', function(e) {
    if (!validateForm()) {
        e.preventDefault();
        const firstError = document.querySelector('.error-message[style*="display: block"], #patient_error[style*="display: block"], #tests_error[style*="display: block"]');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
});

// Patient search functionality
let searchTimeout;
const patientSearch = document.getElementById('patient_search');
const patientIdInput = document.getElementById('patient_id');
const patientDisplay = document.getElementById('selected_patient_display');
const patientResults = document.getElementById('patient_search_results');

function clearPatient() {
    patientIdInput.value = '';
    patientSearch.value = '';
    patientDisplay.style.display = 'none';
    patientDisplay.innerHTML = '';
}

function selectPatient(patient) {
    patientIdInput.value = patient.id;
    patientSearch.value = patient.full_name + ' (' + patient.patient_id + ')';
    patientDisplay.innerHTML = '<strong>المريض المحدد:</strong> ' + patient.full_name + ' (' + patient.patient_id + ')' +
        ' <button type="button" onclick="clearPatient()" style="margin-right: 10px; padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">✕ إلغاء</button>';
    patientDisplay.style.display = 'block';
    patientResults.style.display = 'none';
    document.getElementById('patient_error').style.display = 'none';
}

if (patientSearch) {
    patientSearch.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            patientResults.style.display = 'none';
            return;
        }
        
        searchTimeout = setTimeout(function() {
            fetch(`{{ route('patients.search') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const table = doc.querySelector('table tbody');
                    
                    if (table && table.children.length > 0) {
                        let resultsHTML = '<div style="padding: 10px;">';
                        Array.from(table.children).slice(0, 5).forEach(row => {
                            const cells = row.querySelectorAll('td');
                            if (cells.length >= 2) {
                                const patientId = cells[0].textContent.trim();
                                const name = cells[1].textContent.trim();
                                const link = row.querySelector('a[href*="lab-orders.create"]');
                                if (link) {
                                    const href = link.getAttribute('href');
                                    const match = href.match(/patient_id=(\d+)/);
                                    if (match) {
                                        resultsHTML += `<div onclick="selectPatient({id: '${match[1]}', full_name: '${name}', patient_id: '${patientId}'})" style="padding: 10px; cursor: pointer; border-bottom: 1px solid #eee;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='white'">`;
                                        resultsHTML += `<strong>${name}</strong><br><small>${patientId}</small>`;
                                        resultsHTML += '</div>';
                                    }
                                }
                            }
                        });
                        resultsHTML += '</div>';
                        patientResults.innerHTML = resultsHTML;
                        patientResults.style.display = 'block';
                    } else {
                        patientResults.innerHTML = '<div style="padding: 10px; color: #666;">لا توجد نتائج</div>';
                        patientResults.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
        }, 300);
    });
    
    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!patientSearch.contains(e.target) && !patientResults.contains(e.target)) {
            patientResults.style.display = 'none';
        }
    });
}
</script>
@endpush
@endsection

