# التوثيق التقني الشامل ودليل المطورين (Technical Architecture & Develper Guide)
**المشروع:** نظام إدارة المدارس المتكامل (School Management System ERP)
**الإطار:** Laravel 11 / PHP 8.2

---

## 1. التقنيات والأدوات المستخدمة (Tech Stack)
تم بناء النظام باستخدام أحدث المعايير البرمجية لضمان الأمان، السرعة، وسهولة التوسع مستقبلاً.

- **Backend (الخادم الأساسي):**
  - **اللغة:** PHP 8.2+ (تستفيد من الميزات الحديثة مثل Enum و Match Expressions).
  - **الإطار:** Laravel 11.x (أحدث إصدار مع هيكلة الملفات المبسطة).
  - **قاعدة البيانات:** MySQL 8.0+ (مصممة بعلاقات Relational قوية).
- **Frontend (واجهات المستخدم):**
  - **تصميم الواجهات:** Blade Templates + Bootstrap 5.
  - **الأيقونات:** FontAwesome 6 (للواجهات الحديثة).
  - **التفاعلية (Interactivity):** مكتبة jQuery + AJAX (للتحديثات الحية كالإشعارات بدون إعادة تحميل الصفحة).
- **أنظمة فرعية وحزم مساعدة (Third-Party Packages):**
  - `spatie/laravel-permission`: نظام الأدوار (Roles) والصلاحيات (Permissions).
  - `barryvdh/laravel-dompdf`: لتوليد الإيصالات والفواتير وكشوف المرتبات بصيغة PDF.
  - `Laravel Cache`: مدمج بنظام Redis/File لتسريع جلب الإعدادات والإحصائيات.

---

## 2. ميزات النظام الأساسية (Core Features)
يعتبر النظام متكاملاً (ERP) ويغطي المحاور التالية:
1. **أربع بوابات دخول (4 Portals):** مدير (Admin)، معلم (Teacher)، طالب (Student)، ولي أمر (Parent).
2. **الشؤون الأكاديمية (Academic):** صفوف، شعب، مواد دراسية، تعيين المعلمين، وجداول دراسية (Timetables).
3. **وحدة التقييم (Assessment):** اختبارات (Exams)، كويزات إلكترونية (Quizzes)، واجبات (Homeworks)، درجات (Grades)، وسلوك (Behavior).
4. **شؤون الطلاب (Students):** تسجيل، غياب وحضور، وتتبع رحلات الباص.
5. **الموارد البشرية (HR):** إدارة ملفات المعلمين والموظفين، خطط أسبوعية، تقارير يومية، حضور وانصراف، سلف (Advances) وكشوف رواتب شهرية (Payrolls).
6. **الدائرة المالية (Financials):** فواتير رسوم دراسية بأنواع متعددة، خصومات (Discounts)، وإيصالات دفع (Receipts).
7. **العمليات والتواصل (Operations & Comm):** إعلانات، رسائل خاصة (Messages)، تقويم مدرسي (Calendar)، ونظام إشعارات فوري (Notifications).
8. **النقل المدرسي (Transport):** مسارات، حافلات، والمشتركين من الطلاب.

---

## 3. الأمان والحماية (Security Architecture)
تم تطبيق أقوى معايير الأمان الموصي بها من مجتمع Laravel لحماية النظام من الهجمات الشائعة:

1. **التحكم بالوصول المبني على الأدوار (Role-Based Access Control - RBAC):**
   - تم استخدام `Spatie Permission` لضمان عدم دخول أي مستخدم لصفحة لا يملك صلاحيتها.
   - حماية مسارات (Routes) المعلم والطالب بـ Middlewares المخصصة `check_role`.
2. **سياسات العرض والتصريح (Laravel Policies):**
   - حماية "البيانات نفسها" (Authorization). مثلاً: المعلم يمكنه تعديل *درجات طلابه فقط* وليس طلاب مدرسة الوحدة المجاورة. (تم تطبيق Policies على ملفات: `StudentPolicy`, `GradePolicy`, `HomeworkPolicy`, إلخ).
3. **التحقق وتصفية المدخلات (Form Requests Validation):**
   - لا يتم قبول أي بيانات من المستخدمات مباشرة. تم فصل طبقة التحقق بملفات `Form Requests` مخصصة (مثل `StoreFeeInvoiceRequest`) لضمان خلو البيانات من أي شيفرات خبيثة (XSS).
4. **حماية صفحات الدخول (Rate Limiting/Throttling):**
   - تم تقييد صفحة تسجيل الدخول `login` (5 محاولات في الدقيقة) لمنع هجمات التخمين (Brute Force Attacks).
5. **الحماية من الثغرات التقليدية:**
   - **XSS:** نصوص Blade `{{ }}` تقوم آلياً بتنظيف أي أكواد جافاسكربت مدخلة (Sanitization).
   - **CSRF:** جميع النماذج (Forms) محمية برمز الأمان `@csrf` لمنع التصيد المتقاطع.
   - **SQL Injection:** استخدام (Eloquent ORM) يحمي تماماً من إقحام أوامر SQL خبيثة.

---

## 4. بنية قاعدة البيانات (Database Schema Overview)
تم تصميم الجداول لتدعم التوسع، ومن أهم المفاهيم المطبقة:

- **العلاقات متعددة الأطراف (Polymorphic Relations):**
  - جدول `employee_advances` (السلف): يمكن أن يربط سلفة بمعلم (Teacher) أو موظف (Employee) في جدول واحد عبر `advanceable_type` و `advanceable_id`.
  - جدول `payroll_slips` (مسيرات الرواتب): يقوم بنفس المبدأ لتوحيد جدول الرواتب.
  - جداول `messages` (الرسائل) مدعومة بجدول وسيط `message_recipients` لجمع أنواع مختلفة من المستخدمين.
- **العلاقات المحورية (Pivot Tables):**
  - جدول `teacher_subjects` للربط بين المعلم والمادة.
  - جدول `exam_schedules` مربوط بالشُعب والمواد.

---

## 5. هيكلية الملفات والأكواد (Folder Structure & Code Organization)

يعتمد المشروع على الهيكلية القياسية لـ Laravel 11، ولكن بتنظيم متقدم يستوعب حجم النظام:

```text
school-laravel/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # كنترولرات الإدارة (مثل: DashboardController, ClassController, PayrollController)
│   │   │   ├── Teacher/    # كنترولرات المعلمين (مثل: GradeController, AttendanceController, AdvanceController)
│   │   │   ├── Student/    # كنترولرات الطلاب
│   │   │   └── Parent/     # كنترولرات أولياء الأمور
│   │   ├── Requests/       # ملفات التحقق الأمني (مثل: StoreEmployeeRequest)
│   │   └── Middleware/     # طبقات الحماية والتوجيه (مثل: CheckRole, Authenticate)
│   ├── Models/             # النماذج لتمثيل جداول قواعد البيانات (User, Teacher, Class, Invoice)
│   └── Policies/           # قوانين الأمان (مثل StudentPolicy التي تمنع تعديل بيانات طالب إلا بصلاحية)
│
├── bootstrap/
│   └── app.php             # في Laravel 11 هنا يتم تسجيل الـ Middlewares والـ Exceptions بدلاً من Kernel
│
├── config/                 # إعدادات النظام وقواعد البيانات
│
├── database/
│   ├── migrations/         # ملفات بناء الجداول وتسلسلها الزمني 
│   └── seeders/            # ملفات حقن البيانات الديمو (للاختبارات)
│
├── resources/
│   └── views/              # ملفات (Blade) لتصاميم واجهة المستخدم
│       ├── layouts/        # القوالب الأساسية (App layout, Sidebar, Header)
│       ├── admin/          # واجهات الإدارة مقسمة لمجلدات (classes, hr, transports.. الخ)
│       ├── teacher/        # واجهات حساب المعلم
│       ├── student/        # واجهات حساب الطالب
│       ├── parent/         # واجهات حساب ولي الأمر
│       └── auth/           # واجهات تسجيل الدخول والنسيان
│
├── routes/
│   ├── web.php             # يحتوي على رواتب (Routes) النظام الـ 4، منظمة داخل مجموعات Groups
│   ├── auth.php            # راوتس وتوجيهات تسجيل الدخول المدعومة بـ Rate Limiter
│   └── api.php             # واجهات برمجة التطبيقات (APIs) لربط النظام بتطبيق الجوال مستقبلاً
│
├── storage/
│   └── app/public/         # ملفات النظام والوسائط المحملة (Files, Avatars, Exam PDFs)
│
└── tests/                  # مساحات لكتابة اختبارات الوحدة (Unit testing) لضمان جودة الأكواد
```

---

## 6. استراتيجيات تحسين الأداء (Performance Optimization)
لضمان سرعة النظام حتى مع وجود آلاف الطلاب:

1. **الذاكرة المؤقتة (Caching):**
   - تم استخدام `Cache::remember` لحفظ الإحصائيات الدائمة في لوحة التحكم وعرضها الفوري من الذاكرة لتقليل الضغط على قاعدة البيانات.
   - ملفات الإعدادات (Settings) مخزنة في الـ Cache وتتحدث تلقائياً عند تغييرها.
2. **التحميل المسبق للعلاقات (Eager Loading):**
   - تم تقليل مشكلة الـ (N+1 Query) بشكل كلي في النظام بتمرير دالة `with()` في الـ Controllers. مثلاً: عرض الصفوف مع شُعبها عبر `ClassList::with('sections')->get()`.

---

## 7. الخلاصة 
هذا النظام تم بناؤه بأساسيات **Solid Principles**، مما يعني أنه (قابل للإدارة، قابل للاختبار، وآمن جداً). الأكواد مكتوبة بطريقة "نظيفة" (Clean Code) والفصل بين الأدوار تم بشكل هندسي دقيق ليسهل على أي فريق برمجي آخر قراءة الكود وتطويره لاحقاً.
