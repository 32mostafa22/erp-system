# دليل رفع Laravel على Render.com (خطوة بخطوة)

## 🎯 لماذا Render.com؟

- ✅ **مجاني تماماً**
- ✅ **يدعم Laravel بشكل ممتاز**
- ✅ **قاعدة بيانات مجانية (PostgreSQL)**
- ✅ **SSL مجاني تلقائياً**
- ✅ **سهل جداً - خطوات بسيطة**
- ✅ **رابط مباشر مثل: `your-app.onrender.com`**

---

## 📋 المتطلبات:

1. حساب GitHub (مجاني)
2. حساب Render.com (مجاني)
3. مشروع Laravel جاهز

---

## 🚀 الخطوات التفصيلية:

### الخطوة 1: رفع المشروع على GitHub

#### أ. إنشاء حساب GitHub (إذا لم يكن لديك)
- اذهب إلى: https://github.com
- اضغط "Sign up"
- سجل حساب جديد

#### ب. إنشاء مستودع جديد (Repository)
1. اضغط على **"+"** في أعلى الصفحة
2. اختر **"New repository"**
3. املأ البيانات:
   - **Repository name:** `erp-system` (أو أي اسم تريده)
   - **Description:** (اختياري) ERP System Laravel
   - اختر **"Private"** أو **"Public"**
   - **⚠️ مهم:** لا تضع علامة على "Initialize with README"
4. اضغط **"Create repository"**

#### ج. رفع المشروع من الكمبيوتر

افتح **Command Prompt** أو **PowerShell** في مجلد المشروع:

```bash
# 1. تهيئة Git (إذا لم تكن مهيأ)
git init

# 2. إضافة جميع الملفات
git add .

# 3. عمل commit
git commit -m "Initial commit - ERP System"

# 4. إضافة رابط GitHub (استبدل YOUR_USERNAME باسمك)
git remote add origin https://github.com/YOUR_USERNAME/erp-system.git

# 5. رفع المشروع
git branch -M main
git push -u origin main
```

**ملاحظة:** سيطلب منك اسم المستخدم وكلمة المرور لـ GitHub

---

### الخطوة 2: إنشاء حساب على Render.com

1. اذهب إلى: https://render.com
2. اضغط **"Get Started for Free"**
3. اختر **"Sign up with GitHub"** (أسهل طريقة)
4. سيوافق على الصلاحيات المطلوبة

---

### الخطوة 3: إنشاء قاعدة بيانات PostgreSQL

1. في لوحة Render، اضغط **"New +"**
2. اختر **"PostgreSQL"**
3. املأ البيانات:
   - **Name:** `erp-database`
   - **Database:** `erp_database`
   - **User:** `erp_user`
   - **Region:** اختر الأقرب لك
   - **Plan:** اختر **"Free"**
4. اضغط **"Create Database"**
5. **⚠️ مهم جداً:** انتظر حتى يتم إنشاء قاعدة البيانات (دقيقة أو دقيقتين)
6. **احفظ معلومات الاتصال:**
   - **Internal Database Host:** (مثل: `dpg-xxxxx-a.oregon-postgres.render.com`)
   - **Database:** `erp_database`
   - **User:** `erp_user`
   - **Password:** (سيظهر لك - احفظه!)
   - **Port:** `5432`

---

### الخطوة 4: إنشاء Web Service

1. في لوحة Render، اضغط **"New +"**
2. اختر **"Web Service"**
3. اختر **"Connect GitHub"**
4. سيوافق على الصلاحيات
5. اختر المستودع `erp-system`
6. اضغط **"Connect"**

#### إعدادات الخدمة:

- **Name:** `erp-system` (أو أي اسم تريده)
- **Region:** اختر الأقرب لك
- **Branch:** `main`
- **Root Directory:** (اتركه فارغ)
- **Environment:** `PHP`
- **Build Command:**
  ```
  composer install --no-dev --optimize-autoloader && php artisan config:cache && php artisan route:cache && php artisan view:cache
  ```
- **Start Command:**
  ```
  php artisan serve --host=0.0.0.0 --port=$PORT
  ```
- **Plan:** اختر **"Free"**

7. اضغط **"Create Web Service"**

---

### الخطوة 5: إضافة Environment Variables

في صفحة Web Service، اذهب إلى **"Environment"** في القائمة الجانبية:

#### أ. إنشاء APP_KEY

في الكمبيوتر، افتح Command Prompt في مجلد المشروع:

```bash
php artisan key:generate --show
```

انسخ المفتاح الذي سيظهر (مثل: `base64:xxxxxxxxxxxxx`)

#### ب. إضافة المتغيرات في Render

في قسم **"Environment Variables"**، اضغط **"Add Environment Variable"** وأضف:

```
APP_NAME=ERP System
APP_ENV=production
APP_KEY=base64:xxxxxxxxxxxxx (الصق المفتاح الذي نسخته)
APP_DEBUG=false
APP_URL=https://erp-system.onrender.com (سيتم تحديثه تلقائياً)

DB_CONNECTION=pgsql
DB_HOST=dpg-xxxxx-a.oregon-postgres.render.com (من معلومات قاعدة البيانات)
DB_PORT=5432
DB_DATABASE=erp_database
DB_USERNAME=erp_user
DB_PASSWORD=your-password (من معلومات قاعدة البيانات)

LOG_CHANNEL=stack
LOG_LEVEL=error
```

**⚠️ مهم:**
- استبدل `DB_HOST` و `DB_PASSWORD` بالقيم الحقيقية من قاعدة البيانات
- `APP_URL` سيتم تحديثه تلقائياً بعد النشر

---

### الخطوة 6: تشغيل Migrations

بعد أن يبدأ الخدمة (ستجد زر "Manual Deploy" أو ستبدأ تلقائياً):

1. اذهب إلى **"Shell"** في القائمة الجانبية
2. اضغط **"Connect"**
3. اكتب الأوامر التالية:

```bash
php artisan migrate --force
php artisan db:seed --force
```

4. اضغط Enter بعد كل أمر

---

### الخطوة 7: جاهز! 🎉

بعد اكتمال النشر:
- ستحصل على رابط مثل: `https://erp-system.onrender.com`
- اضغط على الرابط لفتح الموقع
- جرب تسجيل الدخول

---

## 🔄 تحديث الموقع لاحقاً:

عندما تريد تحديث الموقع:

```bash
git add .
git commit -m "Update description"
git push
```

سيتم تحديث الموقع تلقائياً على Render!

---

## ⚠️ ملاحظات مهمة:

### 1. Cold Start
- أول طلب بعد فترة قد يستغرق 30-60 ثانية
- هذا طبيعي في الخطة المجانية

### 2. قاعدة البيانات
- قاعدة البيانات المجانية قد تنام بعد 90 يوم من عدم الاستخدام
- لكن يمكن إيقاظها بطلب واحد

### 3. الملفات والصور
- استخدم `Storage::disk('public')` للملفات
- أو استخدم خدمة تخزين سحابي (Cloudinary, AWS S3)

### 4. الأمان
- ✅ لا ترفع ملف `.env` على GitHub
- ✅ استخدم Environment Variables في Render
- ✅ تأكد من `APP_DEBUG=false`

---

## 🐛 حل المشاكل الشائعة:

### مشكلة: "500 Internal Server Error"
**الحل:**
1. اذهب إلى **"Logs"** في Render
2. اقرأ رسالة الخطأ
3. تحقق من `APP_KEY` في Environment Variables
4. تأكد من معلومات قاعدة البيانات

### مشكلة: "Database connection failed"
**الحل:**
1. تحقق من `DB_HOST` و `DB_PASSWORD`
2. تأكد من أن قاعدة البيانات تعمل (Status: Available)
3. استخدم **Internal Database Host** وليس External

### مشكلة: "Storage link not working"
**الحل:**
في Shell:
```bash
php artisan storage:link
```

### مشكلة: "Class not found"
**الحل:**
في Shell:
```bash
composer install --no-dev --optimize-autoloader
```

---

## 📞 الدعم:

- **Render Docs:** https://render.com/docs
- **Laravel Docs:** https://laravel.com/docs

---

## ✅ قائمة التحقق:

- [ ] المشروع مرفوع على GitHub
- [ ] حساب Render.com تم إنشاؤه
- [ ] قاعدة بيانات PostgreSQL تم إنشاؤها
- [ ] Web Service تم إنشاؤه
- [ ] Environment Variables تم إضافتها
- [ ] Migrations تم تشغيلها
- [ ] الموقع يعمل على الرابط

---

**بالتوفيق! 🚀**

