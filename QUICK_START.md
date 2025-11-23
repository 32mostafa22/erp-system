# دليل البدء السريع - نظام إدارة معمل التحاليل

## ⚡ البدء السريع في 5 خطوات

### 1️⃣ إنشاء قاعدة البيانات

افتح **phpMyAdmin** أو **MySQL Workbench**:

```sql
CREATE DATABASE lab_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

ثم استورد ملف `database.sql`:
- في phpMyAdmin: اختر قاعدة البيانات `lab_erp` → استيراد → اختر ملف `database.sql`

### 2️⃣ تعديل ملف `.env`

```bash
cd erp-system
copy .env.example .env
```

افتح `.env` وعدّل:

```env
DB_DATABASE=lab_erp
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3️⃣ تثبيت المكتبات

```bash
composer install
npm install
```

### 4️⃣ إعداد Laravel

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 5️⃣ تشغيل السيرفر

```bash
php artisan serve
```

افتح المتصفح: **http://localhost:8000/login**

---

## 🔑 بيانات الدخول

| الدور | Username | Password |
|------|----------|----------|
| مدير | `admin` | `password` |
| استقبال | `reception` | `password` |
| فني | `technician` | `password` |
| طبيب | `doctor` | `password` |

---

## ✅ تم! النظام جاهز للاستخدام

راجع ملف `تعليمات_التشغيل.md` للتفاصيل الكاملة.

