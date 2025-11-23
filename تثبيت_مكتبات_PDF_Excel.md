# تثبيت مكتبات PDF و Excel

## المشكلة
مكتبة `barryvdh/laravel-dompdf` غير مثبتة حالياً.

## الحل

### 1. تثبيت مكتبة PDF
```bash
composer require barryvdh/laravel-dompdf
```

### 2. تثبيت مكتبة Excel (إذا لم تكن مثبتة)
```bash
composer require maatwebsite/excel
```

### 3. نشر ملفات التكوين (اختياري)
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 4. تحديث Autoload
```bash
composer dump-autoload
```

## ملاحظات
- بعد تثبيت المكتبات، ستعمل أزرار التصدير PDF و Excel بشكل طبيعي
- إذا ظهرت رسالة خطأ "مكتبة PDF غير مثبتة"، قم بتشغيل الأوامر أعلاه


