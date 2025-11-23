# حل مشكلة Failed opening required server.php

## 🔍 المشكلة
```
Fatal error: Failed opening required 
'D:\soft erp\erp-system\vendor\laravel\framework\src\Illuminate\Foundation\Console/../resources/server.php'
```

---

## ✅ الحلول

### الحل 1: إعادة تثبيت Laravel Framework

```bash
composer remove laravel/framework
composer require laravel/framework:^12.0
composer install
```

### الحل 2: استخدام public/index.php مباشرة

إذا كنت تستخدم XAMPP أو WAMP:

1. **انسخ مجلد `erp-system` إلى `htdocs` أو `www`:**
   - XAMPP: `C:\xampp\htdocs\erp-system`
   - WAMP: `C:\wamp\www\erp-system`

2. **افتح المتصفح على:**
   ```
   http://localhost/erp-system/public
   ```

### الحل 3: إنشاء ملف server.php يدوياً

إذا كان الملف مفقوداً، أنشئ ملف `server.php` في جذر المشروع:

```php
<?php

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';
```

### الحل 4: استخدام XAMPP/WAMP (الأسهل)

1. **شغّل Apache و MySQL** من XAMPP Control Panel

2. **انسخ المشروع:**
   ```bash
   xcopy "D:\soft erp\erp-system" "C:\xampp\htdocs\erp-system" /E /I
   ```

3. **افتح المتصفح:**
   ```
   http://localhost/erp-system/public/login
   ```

### الحل 5: استخدام Laravel Sail (Docker)

إذا كان Docker مثبتاً:

```bash
composer require laravel/sail --dev
php artisan sail:install
./vendor/bin/sail up
```

---

## 🔧 الحل السريع (XAMPP)

### الخطوات:

1. **افتح XAMPP Control Panel**

2. **شغّل Apache و MySQL**

3. **انسخ المشروع:**
   - انسخ مجلد `erp-system` من `D:\soft erp\`
   - الصقه في `C:\xampp\htdocs\`

4. **افتح المتصفح:**
   ```
   http://localhost/erp-system/public/login
   ```

5. **تأكد من ملف `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_DATABASE=lab_erp
   DB_USERNAME=root
   DB_PASSWORD=
   ```

---

## 📋 خطوات بديلة

### استخدام PHP Built-in Server بطريقة مختلفة:

```bash
cd public
php -S localhost:8000
```

ثم افتح: `http://localhost:8000/login`

---

## ⚠️ ملاحظات

- Laravel 12 قد يكون له بنية مختلفة عن الإصدارات السابقة
- استخدام XAMPP/WAMP أسهل وأكثر استقراراً
- تأكد من أن Apache يعمل قبل فتح المتصفح

---

## ✅ الحل الموصى به

**استخدم XAMPP/WAMP:**
1. انسخ المشروع إلى `htdocs` أو `www`
2. افتح `http://localhost/erp-system/public/login`

