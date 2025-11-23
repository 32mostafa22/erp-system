@extends('layouts.app')

@section('title', 'استلام العينات')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">استلام العينات</h2>
    </div>

    <div class="sample-receive-form">
        <div class="form-group">
            <label for="barcode_input">Scan Barcode أو إدخال رقم الطلب</label>
            <div class="input-group">
                <input type="text" 
                       id="barcode_input" 
                       placeholder="أدخل الباركود أو رقم الطلب..."
                       class="form-control">
                <button type="button" id="scan_btn" class="btn btn-primary">بحث</button>
            </div>
        </div>
    </div>

    <div id="order_details" style="display: none;">
        <div class="card" style="margin-top: 20px;">
            <div class="card-header">
                <h3 class="card-title">تفاصيل الطلب</h3>
            </div>
            <div id="order_content"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('scan_btn').addEventListener('click', function() {
    const input = document.getElementById('barcode_input').value;
    if (!input) {
        alert('يرجى إدخال الباركود أو رقم الطلب');
        return;
    }

    fetch('{{ route("samples.scan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            barcode: input,
            order_number: input
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
            return;
        }

        const order = data.labOrder;
        let html = `
            <div class="order-info">
                <p><strong>رقم الطلب:</strong> ${order.order_number}</p>
                <p><strong>المريض:</strong> ${order.patient.full_name}</p>
                <p><strong>التاريخ:</strong> ${order.created_at}</p>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>التحليل</th>
                        <th>نوع العينة</th>
                        <th>حالة الاستلام</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
        `;

        order.tests.forEach(test => {
            const fastingInfo = test.test.requires_fasting ? 
                `<div class="alert alert-warning" style="margin: 5px 0; padding: 8px; background: #fef3c7; border: 1px solid #f59e0b; border-radius: 4px;">
                    <strong>⚠️ تحذير:</strong> هذا التحليل يتطلب صيام ${test.test.fasting_hours || 8} ساعة على الأقل
                    <br><small>يرجى التحقق من أن المريض لم يأكل أو يشرب أي شيء غير الماء</small>
                </div>` : '';
            
            html += `
                <tr>
                    <td>
                        <strong>${test.test.name_ar}</strong>
                        ${fastingInfo}
                    </td>
                    <td>${test.test.sample_type}</td>
                    <td>${test.status === 'sample_received' ? 'تم الاستلام' : 'قيد الانتظار'}</td>
                    <td>
                        ${test.status !== 'sample_received' ? `
                            <button onclick="confirmReceive(${test.id}, ${test.test.requires_fasting ? 1 : 0}, ${test.test.fasting_hours || 8})" class="btn btn-success btn-sm">
                                تأكيد الاستلام
                            </button>
                        ` : '<span class="badge badge-success">تم الاستلام</span>'}
                    </td>
                </tr>
            `;
        });

        html += `
                </tbody>
            </table>
        `;

        document.getElementById('order_content').innerHTML = html;
        document.getElementById('order_details').style.display = 'block';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ أثناء البحث');
    });
});

function confirmReceive(testId, requiresFasting, fastingHours) {
    let fastingWarning = '';
    if (requiresFasting == 1) {
        const message = `⚠️ تحذير: هذا التحليل يتطلب صيام ${fastingHours} ساعة على الأقل\n\n` +
                       `هل تم التحقق من أن المريض:\n` +
                       `- لم يأكل أي شيء لمدة ${fastingHours} ساعة؟\n` +
                       `- لم يشرب أي شيء غير الماء؟\n\n` +
                       `أدخل ملاحظات إن وجدت (أو اتركه فارغاً):`;
        fastingWarning = prompt(message);
    }

    fetch(`/samples/${testId}/confirm`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            fasting_verified: true,
            fasting_warning: fastingWarning || null
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('تم استلام العينة بنجاح');
            location.reload();
        }
    });
}
</script>
@endpush
@endsection

