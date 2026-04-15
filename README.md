# 🎓 نظام إدارة المدرسة — School Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**نظام متكامل لإدارة المدارس يشمل 30+ وحدة عمل مع دعم كامل للعربية والإنجليزية**

</div>

---

## 📋 المحتويات
- [المميزات](#-المميزات)
- [المتطلبات](#-المتطلبات)
- [التثبيت](#-التثبيت)
- [هيكل المشروع](#-هيكل-المشروع)
- [لوحات التحكم](#-لوحات-التحكم)
- [API](#-api)
- [الأمان](#-الأمان)
- [المساهمة](#-المساهمة)

---

## ✨ المميزات

### الأكاديمية
| الميزة | الوصف |
|--------|-------|
| 📚 إدارة الفصول | فصول وشُعب مع تعيين المعلمين |
| 📝 الواجبات | إنشاء وتتبع الواجبات مع مرفقات |
| 📊 الدرجات | تسجيل وتقارير مع تصدير CSV/PDF |
| ✅ الحضور | حضور طلاب ومعلمين (polymorphic) |
| 📅 الجدول الدراسي | جداول أسبوعية لكل فصل |
| 🧪 الاختبارات | اختبارات قصيرة مع تصحيح تلقائي |
| 📋 جدول الامتحانات | جداول امتحانات لكل فصل |
| 📜 الشهادات | شهادات وبطاقات هوية (PDF) |

### الإدارة
| الميزة | الوصف |
|--------|-------|
| 👨‍🎓 الطلاب | تسجيل وإدارة مع ربط أولياء الأمور |
| 👨‍🏫 المعلمون | بيانات وتخصصات وخطط أسبوعية |
| 👪 أولياء الأمور | متابعة أبنائهم وتقاريرهم |
| 🔔 الإعلانات | إعلانات موجهة حسب الفئة |
| 📩 الرسائل | نظام مراسلات داخلي |
| 📅 التقويم | أحداث وإجازات مدرسية |
| 🛡️ الصلاحيات | أدوار وصلاحيات مع Spatie |

### المالية
| الميزة | الوصف |
|--------|-------|
| 💰 الفواتير | فواتير رسوم مع خصومات |
| 🧾 سندات القبض | سندات قبض مع PDF |
| 💎 الخصومات | خصومات نسبية وثابتة |
| 🚌 النقل | خطوط ومركبات واشتراكات |

### الموارد البشرية
| الميزة | الوصف |
|--------|-------|
| 👔 الموظفون | إدارة بيانات الموظفين |
| 💵 الرواتب | كشوف رواتب شهرية |
| 📝 طلبات الإجازة | طلبات وموافقات |

---

## 🔧 المتطلبات

- **PHP** >= 8.2
- **MySQL** >= 8.0
- **Composer** >= 2.0
- **Node.js** >= 18 (للأصول)
- **Apache/Nginx** (أو XAMPP)

---

## 🚀 التثبيت

```bash
# 1. استنساخ المشروع
git clone <repository-url> school-laravel
cd school-laravel

# 2. تثبيت الحزم
composer install

# 3. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 4. إعداد قاعدة البيانات (.env)
# DB_DATABASE=school_db
# DB_USERNAME=root
# DB_PASSWORD=

# 5. تشغيل الهجرات
php artisan migrate --seed

# 6. تشغيل السيرفر
php artisan serve
```

### الحساب الافتراضي
```
البريد: admin@school.com
كلمة المرور: password
```

---

## 📁 هيكل المشروع

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # كنترولرات الإدارة (30+)
│   │   ├── Teacher/        # كنترولرات المعلم
│   │   ├── Student/        # كنترولرات الطالب
│   │   ├── Parent/         # كنترولرات ولي الأمر
│   │   └── Auth/           # كنترولرات المصادقة
│   ├── Requests/           # Form Requests (25+)
│   └── Middleware/         # Security, Localization, Roles
├── Models/                 # 40+ نموذج
├── Policies/               # 8 Policies للصلاحيات
├── Services/               # 4 خدمات
├── Repositories/           # Repository Pattern
└── Notifications/          # 4 إشعارات
```

---

## 👥 لوحات التحكم

| الدور | المسار | الوصف |
|-------|--------|-------|
| 🛡️ مدير | `/admin/dashboard` | إحصائيات شاملة، إعلانات، إدارة كاملة |
| 👨‍🏫 معلم | `/teacher/dashboard` | الحصص، الواجبات، الاختبارات، الخطط |
| 👨‍🎓 طالب | `/student/dashboard` | الدرجات، الواجبات، الاختبارات القادمة |
| 👪 ولي الأمر | `/parent/dashboard` | متابعة الأبناء، الحضور، الدرجات |

---

## 🔌 API

### النقاط المتاحة (v1)

```
GET    /api/v1/students              # قائمة الطلاب
GET    /api/v1/students/{id}         # طالب محدد
GET    /api/v1/teachers              # قائمة المعلمين
GET    /api/v1/classes               # الفصول
GET    /api/v1/classes/{id}/sections # الشُعب
GET    /api/v1/subjects              # المواد
GET    /api/v1/attendance            # الحضور
GET    /api/v1/grades                # الدرجات
GET    /api/v1/announcements         # الإعلانات
GET    /api/v1/dashboard/stats       # إحصائيات (admin)
GET    /api/v1/notifications         # الإشعارات
POST   /api/v1/notifications/mark-read  # قراءة الكل
GET    /api/v1/settings              # الإعدادات
```

### الفلاتر
```
?per_page=20          # عدد العناصر لكل صفحة
?student_id=5         # فلتر حسب الطالب
?class_id=3           # فلتر حسب الفصل
?date=2026-02-23      # فلتر حسب التاريخ
```

---

## 🔒 الأمان

- ✅ **Rate Limiting**: تسجيل الدخول (5/دقيقة)، التسجيل (3/دقيقة)
- ✅ **Policies**: 8 سياسات صلاحيات مفعّلة
- ✅ **CSRF Protection**: حماية كاملة في كل النماذج
- ✅ **Security Headers**: X-Frame-Options, X-XSS-Protection
- ✅ **Form Requests**: 25+ فئة تحقق (Validation)
- ✅ **Caching**: إحصائيات وإعدادات مخزنة مؤقتاً

---

## 🌐 اللغات

النظام يدعم:
- **العربية** (الافتراضية) — RTL
- **English** — LTR

التبديل متاح من شريط التنقل العلوي.

---

## 📄 الترخيص

هذا المشروع مرخص بموجب [MIT License](LICENSE).

---

<div align="center">

**طُوِّر بواسطة محمد أمين الجراش** 🇾🇪

</div>
