# نظام إدارة معمل التحاليل الطبية

نظام إدارة شامل لمعامل التحاليل الطبية مبني على Laravel 12.0

## المتطلبات

- PHP >= 8.2
- MySQL
- Composer
- Node.js & NPM

## التثبيت

1. تثبيت المكتبات:
```bash
composer install
npm install
```

2. إعداد ملف البيئة:
```bash
cp .env.example .env
php artisan key:generate
```

3. تعديل ملف `.env` وإضافة بيانات قاعدة البيانات:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lab_erp
DB_USERNAME=root
DB_PASSWORD=
```

4. تشغيل Migrations و Seeders:
```bash
php artisan migrate
php artisan db:seed
```

5. تشغيل السيرفر:
```bash
php artisan serve
```

## المستخدمين الافتراضيين

بعد تشغيل Seeders، يمكنك تسجيل الدخول باستخدام:

- **مدير النظام**: 
  - Username: `admin`
  - Password: `password`

- **موظف الاستقبال**: 
  - Username: `reception`
  - Password: `password`

- **فني المعمل**: 
  - Username: `technician`
  - Password: `password`

- **طبيب**: 
  - Username: `doctor`
  - Password: `password`

## المميزات

- ✅ تسجيل الدخول مع أدوار مختلفة (Reception, Technician, Doctor, Admin)
- ✅ Dashboard مع إحصائيات شاملة
- ✅ إدارة المرضى (تسجيل، بحث، عرض)
- ✅ إنشاء طلبات التحاليل مع حساب الفاتورة تلقائياً
- ✅ استلام العينات مع الباركود
- ✅ إدخال النتائج مع حساب Flags تلقائياً
- ✅ اعتماد النتائج من الأطباء
- ✅ طباعة النتائج
- ✅ الحسابات والتقارير
- ✅ لوحة إدارة شاملة

## البنية

- **Backend**: Laravel 12.0
- **Frontend**: HTML/CSS/JS (بدون فريم ورك)
- **Database**: MySQL
- **Authentication**: Laravel Session

## الخطوات التالية

1. إضافة المكتبات المطلوبة:
```bash
composer require picqer/php-barcode-generator
composer require barryvdh/laravel-dompdf
composer require simplesoftwareio/simple-qrcode
composer require maatwebsite/excel
```

2. إنشاء باقي Views المطلوبة
3. إضافة وظائف الباركود والـ PDF
4. اختبار النظام بشكل كامل

## الرخصة

MIT
