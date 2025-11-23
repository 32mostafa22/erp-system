@extends('layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">تعديل مستخدم: {{ $user->name }}</h2>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="card-body">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="name">الاسم الكامل <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label for="username">اسم المستخدم <span class="text-danger">*</span></label>
                <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" 
                       value="{{ old('username', $user->username) }}" required>
                @error('username')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="email">البريد الإلكتروني <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label for="password">كلمة المرور الجديدة</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                       minlength="8">
                <small class="form-text text-muted">اتركه فارغاً إذا لم ترد تغيير كلمة المرور</small>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="role">الدور <span class="text-danger">*</span></label>
                <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                    <option value="">اختر الدور</option>
                    <option value="reception" {{ old('role', $user->role) == 'reception' ? 'selected' : '' }}>موظف استقبال</option>
                    <option value="technician" {{ old('role', $user->role) == 'technician' ? 'selected' : '' }}>فني معمل</option>
                    <option value="doctor" {{ old('role', $user->role) == 'doctor' ? 'selected' : '' }}>طبيب</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير النظام</option>
                </select>
                @error('role')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label for="is_active">الحالة</label>
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <label for="is_active">نشط</label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>الصلاحيات <span class="text-danger">*</span></label>
            <div style="margin-bottom: 10px;">
                <button type="button" class="btn btn-sm btn-secondary" onclick="selectAllPermissions()">تحديد الكل</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAllPermissions()">إلغاء تحديد الكل</button>
                <button type="button" class="btn btn-sm btn-info" onclick="selectDefaultByRole()">تحديد حسب الدور</button>
            </div>
            <div class="permissions-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px; margin-top: 10px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                @php
                    $userPermissions = old('permissions', $user->permissions ?? []);
                @endphp
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_patients" value="patients" {{ in_array('patients', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_patients" style="margin: 0; cursor: pointer;">👤 المرضى</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_lab_orders" value="lab_orders" {{ in_array('lab_orders', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_lab_orders" style="margin: 0; cursor: pointer;">📋 طلبات التحاليل</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_samples" value="samples" {{ in_array('samples', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_samples" style="margin: 0; cursor: pointer;">🧪 استلام العينات</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_results" value="results" {{ in_array('results', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_results" style="margin: 0; cursor: pointer;">📊 إدخال النتائج</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_validations" value="validations" {{ in_array('validations', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_validations" style="margin: 0; cursor: pointer;">✅ اعتماد النتائج</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_reports" value="reports" {{ in_array('reports', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_reports" style="margin: 0; cursor: pointer;">📈 التقارير</label>
                </div>
                <div class="checkbox-wrapper" style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="permissions[]" id="perm_accounting" value="accounting" {{ in_array('accounting', $userPermissions) ? 'checked' : '' }}>
                    <label for="perm_accounting" style="margin: 0; cursor: pointer;">💰 الحسابات</label>
                </div>
            </div>
            <small class="form-text text-muted">اختر الصلاحيات التي تريد منحها للمستخدم (Admin لديه جميع الصلاحيات تلقائياً)</small>
        </div>

        <script>
            function selectAllPermissions() {
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = true);
            }
            
            function deselectAllPermissions() {
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
            }
            
            function selectDefaultByRole() {
                const role = document.getElementById('role').value;
                deselectAllPermissions();
                
                const defaultPermissions = {
                    'reception': ['patients', 'lab_orders'],
                    'technician': ['samples', 'results'],
                    'doctor': ['validations', 'reports'],
                    'admin': ['patients', 'lab_orders', 'samples', 'results', 'validations', 'reports', 'accounting']
                };
                
                if (defaultPermissions[role]) {
                    defaultPermissions[role].forEach(perm => {
                        const checkbox = document.getElementById('perm_' + perm);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            }
            
            // تحديث الصلاحيات تلقائياً عند تغيير الدور
            document.getElementById('role').addEventListener('change', function() {
                if (confirm('هل تريد تحديث الصلاحيات تلقائياً حسب الدور المختار؟')) {
                    selectDefaultByRole();
                }
            });
        </script>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection

