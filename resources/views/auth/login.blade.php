<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - نظام إدارة معمل التحاليل</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="logo">
                    <h2>نظام إدارة معمل التحاليل</h2>
                </div>
                <div class="welcome-info">
                    <p class="date-time">{{ now()->format('Y-m-d H:i') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="login-form">
                @csrf

                <div class="form-group">
                    <label for="username">اسم المستخدم / البريد الإلكتروني</label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}" 
                           required 
                           autofocus
                           class="form-control @error('username') is-invalid @enderror">
                    @error('username')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        <span>تذكرني</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>

                <div class="form-footer">
                    <a href="{{ route('password.request') }}" class="forgot-password-link">نسيت كلمة المرور؟</a>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

