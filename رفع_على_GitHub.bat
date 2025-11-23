@echo off
echo ========================================
echo رفع المشروع على GitHub
echo ========================================
echo.
echo يرجى إدخال رابط المستودع على GitHub:
echo مثال: https://github.com/YOUR_USERNAME/erp-system.git
echo.
set /p REPO_URL="الرابط: "

if "%REPO_URL%"=="" (
    echo خطأ: يجب إدخال رابط المستودع!
    pause
    exit /b 1
)

echo.
echo جاري إضافة الـ remote...
git remote add origin %REPO_URL%

if errorlevel 1 (
    echo.
    echo تحذير: قد يكون الـ remote موجود بالفعل. جاري إزالته وإعادة الإضافة...
    git remote remove origin
    git remote add origin %REPO_URL%
)

echo.
echo جاري رفع المشروع...
git push -u origin main

if errorlevel 1 (
    echo.
    echo حدث خطأ في الرفع. قد تحتاج إلى:
    echo 1. التحقق من رابط المستودع
    echo 2. التحقق من صلاحيات GitHub
    echo 3. محاولة: git push -u origin main --force
) else (
    echo.
    echo ========================================
    echo تم رفع المشروع بنجاح!
    echo ========================================
)

pause

