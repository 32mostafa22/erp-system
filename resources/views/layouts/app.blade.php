<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة معمل التحاليل')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    @auth
    <div class="sidebar-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <div class="logo-icon">🔬</div>
                    <h2>معمل التحاليل</h2>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">لوحة التحكم</span>
                </a>
                
                @if(auth()->user()->canAccess('patients'))
                <div class="nav-section">
                    <div class="nav-section-title">المرضى</div>
                    <a href="{{ route('patients.create') }}" class="nav-item {{ request()->routeIs('patients.create') ? 'active' : '' }}">
                        <span class="nav-icon">➕</span>
                        <span class="nav-text">تسجيل مريض</span>
                    </a>
                    <a href="{{ route('patients.search') }}" class="nav-item {{ request()->routeIs('patients.search') ? 'active' : '' }}">
                        <span class="nav-icon">🔍</span>
                        <span class="nav-text">بحث عن مريض</span>
                    </a>
                </div>
                @endif
                
                @if(auth()->user()->canAccess('lab_orders'))
                <a href="{{ route('lab-orders.create') }}" class="nav-item {{ request()->routeIs('lab-orders.*') ? 'active' : '' }}">
                    <span class="nav-icon">📋</span>
                    <span class="nav-text">طلب تحليل جديد</span>
                </a>
                @endif
                
                @if(auth()->user()->canAccess('samples'))
                <a href="{{ route('samples.receive') }}" class="nav-item {{ request()->routeIs('samples.*') ? 'active' : '' }}">
                    <span class="nav-icon">📦</span>
                    <span class="nav-text">استلام عينات</span>
                </a>
                @endif
                
                @if(auth()->user()->canAccess('results'))
                <a href="{{ route('results.entry') }}" class="nav-item {{ request()->routeIs('results.*') ? 'active' : '' }}">
                    <span class="nav-icon">✏️</span>
                    <span class="nav-text">إدخال النتائج</span>
                </a>
                @endif
                
                @if(auth()->user()->canAccess('validations'))
                <a href="{{ route('validations.index') }}" class="nav-item {{ request()->routeIs('validations.*') ? 'active' : '' }}">
                    <span class="nav-icon">✅</span>
                    <span class="nav-text">اعتماد النتائج</span>
                </a>
                @endif
                
                @if(auth()->user()->canAccess('reports'))
                <div class="nav-section">
                    <div class="nav-section-title">التقارير</div>
                    <a href="{{ route('reports.daily') }}" class="nav-item {{ request()->routeIs('reports.daily') ? 'active' : '' }}">
                        <span class="nav-icon">📈</span>
                        <span class="nav-text">التقرير اليومي</span>
                    </a>
                    <a href="{{ route('reports.monthly') }}" class="nav-item {{ request()->routeIs('reports.monthly') ? 'active' : '' }}">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">التقرير الشهري</span>
                    </a>
                </div>
                @endif
                
                @if(auth()->user()->canAccess('accounting'))
                <div class="nav-section">
                    <div class="nav-section-title">الحسابات</div>
                    <a href="{{ route('accounting.doctors') }}" class="nav-item {{ request()->routeIs('accounting.doctors') ? 'active' : '' }}">
                        <span class="nav-icon">👨‍⚕️</span>
                        <span class="nav-text">حسابات الأطباء</span>
                    </a>
                    <a href="{{ route('accounting.companies') }}" class="nav-item {{ request()->routeIs('accounting.companies') ? 'active' : '' }}">
                        <span class="nav-icon">🏢</span>
                        <span class="nav-text">حسابات الشركات</span>
                    </a>
                </div>
                @endif
                
                @if(auth()->user()->isAdmin())
                <div class="nav-section">
                    <div class="nav-section-title">الإدارة</div>
                    <a href="{{ route('admin.tests.index') }}" class="nav-item {{ request()->routeIs('admin.tests.*') ? 'active' : '' }}">
                        <span class="nav-icon">🧪</span>
                        <span class="nav-text">إدارة التحاليل</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <span class="nav-icon">👥</span>
                        <span class="nav-text">إدارة المستخدمين</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <span class="nav-icon">⚙️</span>
                        <span class="nav-text">الإعدادات</span>
                    </a>
                </div>
                @endif
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <div class="user-details">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">
                            @if(auth()->user()->isAdmin()) مدير
                            @elseif(auth()->user()->isReception()) استقبال
                            @elseif(auth()->user()->isTechnician()) فني
                            @elseif(auth()->user()->isDoctor()) طبيب
                            @endif
                        </div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <span class="nav-icon">🚪</span>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>
    @endauth

    <main class="main-content {{ auth()->check() ? 'with-sidebar' : '' }}">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
    
    @push('styles')
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', 'Cairo', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar-wrapper {
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            width: 280px;
            z-index: 1000;
            background: linear-gradient(180deg, #F3E8FF 0%, #E9D5FF 50%, #F3E8FF 100%);
            box-shadow: -2px 0 15px rgba(139, 92, 246, 0.15);
            border-left: 1px solid rgba(139, 92, 246, 0.2);
        }
        
        .sidebar {
            display: flex;
            flex-direction: column;
            height: 100%;
            color: #4C1D95;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 2px solid rgba(139, 92, 246, 0.2);
            background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 50%, #C4B5FD 100%);
            box-shadow: 0 2px 10px rgba(139, 92, 246, 0.2);
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-icon {
            font-size: 36px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        
        .sidebar-logo h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #FFFFFF;
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
            letter-spacing: 0.5px;
        }
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 15px 0;
            scrollbar-width: thin;
            scrollbar-color: rgba(139, 92, 246, 0.3) transparent;
        }
        
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(139, 92, 246, 0.3);
            border-radius: 3px;
        }
        
        .nav-section {
            margin: 20px 0;
        }
        
        .nav-section-title {
            padding: 10px 20px 8px 20px;
            font-size: 12px;
            text-transform: uppercase;
            color: #7C3AED;
            font-weight: 700;
            letter-spacing: 1.2px;
            background: rgba(139, 92, 246, 0.1);
            margin-bottom: 5px;
            border-right: 3px solid #8B5CF6;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: #5B21B6;
            text-decoration: none;
            transition: all 0.3s ease;
            border-right: 4px solid transparent;
            margin: 2px 10px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
        }
        
        .nav-item:hover {
            background: rgba(139, 92, 246, 0.15);
            color: #6D28D9;
            border-right-color: #8B5CF6;
            transform: translateX(-3px);
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.15);
        }
        
        .nav-item.active {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.2) 0%, rgba(167, 139, 250, 0.15) 100%);
            color: #6D28D9;
            border-right-color: #8B5CF6;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(139, 92, 246, 0.2);
        }
        
        .nav-icon {
            font-size: 22px;
            width: 28px;
            text-align: center;
            filter: drop-shadow(0 1px 2px rgba(0,0,0,0.1));
        }
        
        .nav-text {
            flex: 1;
            letter-spacing: 0.3px;
        }
        
        .sidebar-footer {
            border-top: 2px solid rgba(139, 92, 246, 0.2);
            padding: 20px;
            background: linear-gradient(180deg, rgba(139, 92, 246, 0.1) 0%, rgba(167, 139, 250, 0.05) 100%);
            box-shadow: 0 -2px 10px rgba(139, 92, 246, 0.1);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 12px;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8B5CF6 0%, #A78BFA 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 20px;
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.5);
        }
        
        .user-details {
            flex: 1;
        }
        
        .user-name {
            font-weight: 700;
            font-size: 15px;
            color: #5B21B6;
            margin-bottom: 3px;
        }
        
        .user-role {
            font-size: 12px;
            color: #7C3AED;
            font-weight: 500;
            background: rgba(139, 92, 246, 0.1);
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
        }
        
        .logout-form {
            width: 100%;
        }
        
        .btn-logout {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
        }
        
        .btn-logout:hover {
            background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
        }
        
        .main-content {
            min-height: 100vh;
            padding: 25px;
            background: #F9FAFB;
        }
        
        .main-content.with-sidebar {
            margin-right: 280px;
        }
        
        @media (max-width: 768px) {
            .sidebar-wrapper {
                transform: translateX(100%);
                transition: transform 0.3s;
            }
            
            .sidebar-wrapper.open {
                transform: translateX(0);
            }
            
            .main-content.with-sidebar {
                margin-right: 0;
            }
        }
    </style>
    @endpush
</body>
</html>

