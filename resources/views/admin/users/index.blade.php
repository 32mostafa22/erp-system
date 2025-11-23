@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title">إدارة المستخدمين</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">إضافة مستخدم جديد</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>اسم المستخدم</th>
                    <th>البريد</th>
                    <th>الدور</th>
                    <th>الصلاحيات</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="badge badge-danger">مدير</span>
                        @elseif($user->role == 'reception')
                            <span class="badge badge-info">استقبال</span>
                        @elseif($user->role == 'technician')
                            <span class="badge badge-success">فني</span>
                        @else
                            <span class="badge badge-warning">طبيب</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $permissions = $user->permissions ?? $user->getDefaultPermissions();
                            $permissionLabels = [
                                'patients' => 'المرضى',
                                'lab_orders' => 'طلبات التحاليل',
                                'samples' => 'استلام العينات',
                                'results' => 'إدخال النتائج',
                                'validations' => 'اعتماد النتائج',
                                'reports' => 'التقارير',
                                'accounting' => 'الحسابات',
                            ];
                        @endphp
                        @if($user->isAdmin())
                            <span class="badge badge-primary">جميع الصلاحيات</span>
                        @elseif(empty($permissions))
                            <span class="text-muted">لا توجد صلاحيات</span>
                        @else
                            <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                @foreach($permissions as $perm)
                                    <span class="badge badge-secondary" style="font-size: 10px;">
                                        {{ $permissionLabels[$perm] ?? $perm }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">نشط</span>
                        @else
                            <span class="badge badge-danger">غير نشط</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-info btn-sm" title="تعديل الصلاحيات">
                            <span>✏️</span> تعديل
                        </a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" title="حذف">
                                <span>🗑️</span> حذف
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>
@endsection

