{{--
    الشريط الجانبي (Sidebar)
    يعرض القائمة الرئيسية للتطبيق بناءً على دور المستخدم (مدير/معلم/طالب/ولي أمر).
    يحتوي على: الشعار، معلومات المستخدم، بحث في القائمة، مجموعات الروابط القابلة للطي.
    يتضمن سكريبت بحث ديناميكي لتصفية عناصر القائمة.
--}}
@php
    $role = auth()->user()->role ?? 'guest';
    $current_route = Route::currentRouteName() ?? '';
    try {
        $school_type = \App\Models\Setting::where('key', 'school_type')->value('value_ar') ?? 'private';
    } catch(\Exception $e) {
        $school_type = 'private';
    }
@endphp

<aside class="sidebar sidebar-redesign" id="sidebar" role="navigation" aria-label="{{ __('Main navigation') }}">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <span class="sidebar-brand-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor" width="22" height="22"><path d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9v28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5V291.9c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l91-32.8C262.9 148.3 291.3 152 320 152s57.1-3.7 71.9-10.1l91 32.8c19.6 7.8 36.3 20.2 49.2 35.7c17.7 22.8 27.9 51.3 27.9 81.5v24.6c-6 13.3-10.3 27.8-13.5 41.9c-6.4 27.5-10.7 65.9-2.1 108.7c.8 4.3 3.4 8.1 7.1 10.4s8.2 3.1 12.4 2l64-16c5.2-1.3 9.4-5.1 11.2-10.2s.9-10.7-2.4-15c-8.5-11.8-16-24.6-22.5-37.6C602.8 349.6 592 320.3 592 291.9V263.8c0-32.1-9.3-62.5-25.6-88.5l57.9-20.9C633.7 179.1 640 170.1 640 160s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM352 466L320 482l-32-16v-89.8l32 21.3l32-21.3V466zM250.7 296v62.4l50.2 33.5c8.3 5.5 19 5.5 27.2 0l50.2-33.5V296z"/></svg></span>
            <span class="sidebar-brand-text">{{ config('app.name') }}</span>
        </div>
    </div>

    @auth
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <span>{{ mb_strtoupper(mb_substr(Auth::user()->{'full_name_'.app()->getLocale()} ?? Auth::user()->name ?? 'U', 0, 1)) }}</span>
        </div>
        <div class="sidebar-user-info">
            <span class="sidebar-user-name">{{ Auth::user()->{'full_name_'.app()->getLocale()} ?? Auth::user()->name }}</span>
            <span class="sidebar-user-role">{{ __(Auth::user()->role) }}</span>
        </div>
    </div>
    @endauth

    {{-- بحث القائمة الجانبية --}}
    <div class="sidebar-search">
        <div class="sidebar-search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="sidebarSearch" placeholder="{{ __('البحث في القائمة...') }}" autocomplete="off">
        </div>
    </div>

    <nav class="sidebar-nav" id="sidebar-nav" aria-label="{{ __('Menu') }}">
    <ul class="sidebar-menu">
        @if ($role == 'admin')
            <li><a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="18" height="18" style="margin-inline-end: 12px;"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM256 416c35.3 0 64-28.7 64-64c0-17.4-7-33.1-18.4-44.6L366 163.7c6-21.1-14.8-41.9-35.9-35.9L186.4 242.4C175 253.9 168 269.6 168 288c0 35.3 28.7 64 64 64zM232 288a24 24 0 1 0 48 0 24 24 0 1 0 -48 0z"/></svg> {{ __('لوحة التحكم') }}</a></li>

            {{-- الطلاب والمعلمين --}}
            <li class="sidebar-group {{ request()->routeIs('admin.students.*', 'admin.teachers.*', 'admin.parents.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الطلاب والمعلمين') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.students.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-graduate"></i> {{ __('الطلاب') }}</a></li>
                    <li><a href="{{ route('admin.teachers.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-chalkboard-teacher"></i> {{ __('المعلمين') }}</a></li>
                    <li><a href="{{ route('admin.parents.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.parents.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-friends"></i> {{ __('أولياء الأمور') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- الشؤون الأكاديمية --}}
            <li class="sidebar-group {{ request()->routeIs('admin.classes.*', 'admin.subjects.*', 'admin.teacher-subjects.*', 'admin.timetable.*', 'admin.attendance.*', 'admin.grades.*', 'admin.homework.*', 'admin.exams.*', 'admin.promotions.*', 'admin.predictions.*', 'admin.substitutes.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الشؤون الأكاديمية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.classes.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-layer-group"></i> {{ __('الصفوف') }}</a></li>
                    <li><a href="{{ route('admin.subjects.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book"></i> {{ __('المواد') }}</a></li>
                    <li><a href="{{ route('admin.teacher-subjects.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.teacher-subjects.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-link"></i> {{ __('تعيين المواد') }}</a></li>
                    <li><a href="{{ route('admin.timetable.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.timetable.index') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar-alt"></i> {{ __('الجدول الدراسي') }}</a></li>
                    <li><a href="{{ route('admin.timetable.smart') }}" class="sidebar-nav-link {{ request()->routeIs('admin.timetable.smart*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-magic"></i> {{ __('التوليد الذكي للجدول') }}</a></li>
                    <li><a href="{{ route('admin.substitutes.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.substitutes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-friends"></i> {{ __('بدائل المعلمين') }}</a></li>
                    <li><a href="{{ route('admin.attendance.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-clipboard-check"></i> {{ __('الحضور والغياب') }}</a></li>
                    <li><a href="{{ route('admin.grades.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-star"></i> {{ __('الدرجات') }}</a></li>
                    <li><a href="{{ route('admin.grade-archives.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.grade-archives.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-archive"></i> {{ __('أرشيف الدرجات') }}</a></li>
                    <li><a href="{{ route('admin.homework.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.homework.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book-open"></i> {{ __('الواجبات') }}</a></li>
                    <li><a href="{{ route('admin.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.exams.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-alt"></i> {{ __('جدول الامتحانات') }}</a></li>
                    <li><a href="{{ route('admin.grades.sheet') }}" class="sidebar-nav-link {{ request()->routeIs('admin.grades.sheet') ? 'active' : '' }}" tabindex="0"><i class="fas fa-clipboard-list"></i> {{ __('كشف الدرجات') }}</a></li>
                    <li><a href="{{ route('admin.promotions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-level-up-alt"></i> {{ __('الترقية الأكاديمية') }}</a></li>
                    <li><a href="{{ route('admin.predictions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.predictions.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-brain"></i> {{ __('التنبؤ بالأداء') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- التقارير والمتابعة --}}
            <li class="sidebar-group {{ request()->routeIs('admin.weekly-plans.*', 'admin.teacher-attendance.*', 'admin.behavior.*', 'admin.reports.*', 'admin.ai-reports.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('التقارير والمتابعة') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.weekly-plans.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.weekly-plans.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-tasks"></i> {{ __('الخطط الأسبوعية') }}</a></li>
                    <li><a href="{{ route('admin.teacher-attendance.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.teacher-attendance.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-check"></i> {{ __('حضور المعلمين') }}</a></li>
                    <li><a href="{{ route('admin.behavior.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.behavior.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-shield"></i> {{ __('سلوك الطلاب') }}</a></li>
                    <li><a href="{{ route('admin.reports.attendance') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.attendance') ? 'active' : '' }}" tabindex="0"><i class="fas fa-chart-bar"></i> {{ __('تقرير الحضور') }}</a></li>
                    <li><a href="{{ route('admin.reports.students') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.students') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-graduate"></i> {{ __('تقارير الطلاب') }}</a></li>
                    <li><a href="{{ route('admin.ai-reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.ai-reports.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-robot"></i> {{ __('التقارير الذكية') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- العمليات المدرسية --}}
            <li class="sidebar-group {{ request()->routeIs('admin.announcements.*', 'admin.library.*', 'messages.*', 'admin.calendar.*', 'admin.leave-requests.*', 'admin.admissions.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('العمليات المدرسية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.announcements.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-bullhorn"></i> {{ __('الإعلانات') }}</a></li>
                    <li><a href="{{ route('admin.library.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.library.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book"></i> {{ __('المكتبة') }}</a></li>
                    <li><a href="{{ route('messages.index') }}" class="sidebar-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-envelope"></i> {{ __('الرسائل') }}</a></li>
                    <li><a href="{{ route('admin.calendar.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.calendar.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar"></i> {{ __('التقويم') }}</a></li>
                    <li><a href="{{ route('admin.leave-requests.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.leave-requests.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-plane-departure"></i> {{ __('طلبات الإجازة') }}</a></li>
                    <li><a href="{{ route('admin.admissions.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.admissions.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-plus"></i> {{ __('طلبات القبول') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- النقل المدرسي --}}
            <li class="sidebar-group {{ request()->routeIs('admin.transport-routes.*', 'admin.transport-vehicles.*', 'admin.transport-subscribers.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('النقل المدرسي') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.transport-routes.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.transport-routes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-route"></i> {{ __('المسارات') }}</a></li>
                    <li><a href="{{ route('admin.transport-vehicles.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.transport-vehicles.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-bus"></i> {{ __('المركبات') }}</a></li>
                    <li><a href="{{ route('admin.transport-subscribers.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.transport-subscribers.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-users-cog"></i> {{ __('المشتركين') }}</a></li>
                    </ul>
                </div>
            </li>

            @if($school_type !== 'government')
            {{-- الشؤون المالية --}}
            <li class="sidebar-group {{ request()->routeIs('admin.fee-types.*', 'admin.fee-invoices.*', 'admin.receipts.*', 'admin.discounts.*', 'admin.expense-categories.*', 'admin.expenses.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الشؤون المالية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.fee-types.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.fee-types.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-tags"></i> {{ __('أنواع الرسوم') }}</a></li>
                    <li><a href="{{ route('admin.fee-invoices.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.fee-invoices.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-invoice-dollar"></i> {{ __('فواتير الرسوم') }}</a></li>
                    <li><a href="{{ route('admin.receipts.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.receipts.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-receipt"></i> {{ __('الإيصالات (مقبوضات)') }}</a></li>
                    <li><a href="{{ route('admin.discounts.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-percentage"></i> {{ __('الخصومات') }}</a></li>
                    <li><a href="{{ route('admin.expense-categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.expense-categories.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-folder"></i> {{ __('تصنيفات المصروفات') }}</a></li>
                    <li><a href="{{ route('admin.expenses.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-money-bill-wave"></i> {{ __('المصروفات (مدفوعات)') }}</a></li>
                    <li><a href="{{ route('admin.financial-reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.financial-reports.index') ? 'active' : '' }}" tabindex="0"><i class="fas fa-chart-line"></i> {{ __('التقرير المالي P&L') }}</a></li>
                    </ul>
                </div>
            </li>
            @endif

            {{-- الموارد البشرية --}}
            <li class="sidebar-group {{ request()->routeIs('admin.hr.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الموارد البشرية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.hr.employees.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.hr.employees.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-users-cog"></i> {{ __('الموظفين') }}</a></li>
                    <li><a href="{{ route('admin.hr.salaries.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.hr.salaries.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-money-check-alt"></i> {{ __('الرواتب') }}</a></li>
                    <li><a href="{{ route('admin.hr.advances.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.hr.advances.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-hand-holding-usd"></i> {{ __('السلف') }}</a></li>
                    <li><a href="{{ route('admin.hr.payrolls.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.hr.payrolls.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-invoice-dollar"></i> {{ __('كشوف المرتبات') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- الإعدادات والنظام --}}
            <li class="sidebar-group {{ request()->routeIs('admin.admins.*', 'admin.front_settings.*', 'admin.settings.*', 'admin.logs.*', 'admin.backup.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الإعدادات والنظام') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('admin.admins.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-shield"></i> {{ __('إدارة المسؤولين') }}</a></li>
                    <li><a href="{{ route('admin.front_settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.front_settings.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-globe"></i> {{ __('إدارة محتوى الموقع') }}</a></li>
                    <li><a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-cog"></i> {{ __('الإعدادات') }}</a></li>
                    <li><a href="{{ route('admin.logs.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-history"></i> {{ __('سجلات النشاط') }}</a></li>
                    <li><a href="{{ route('admin.backup.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.backup.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-database"></i> {{ __('النسخ الاحتياطي') }}</a></li>
                    </ul>
                </div>
            </li>

        @elseif ($role == 'teacher')
            <li><a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="18" height="18" style="margin-inline-end: 12px;"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM256 416c35.3 0 64-28.7 64-64c0-17.4-7-33.1-18.4-44.6L366 163.7c6-21.1-14.8-41.9-35.9-35.9L186.4 242.4C175 253.9 168 269.6 168 288c0 35.3 28.7 64 64 64zM232 288a24 24 0 1 0 48 0 24 24 0 1 0 -48 0z"/></svg> {{ __('لوحة التحكم') }}</a></li>

            {{-- الشؤون الأكاديمية --}}
            <li class="sidebar-group {{ request()->routeIs('teacher.attendance.*', 'teacher.grades.*', 'teacher.homework.*', 'teacher.behavior.*', 'teacher.timetable.*', 'teacher.quizzes.*', 'teacher.exams.*', 'teacher.files.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الشؤون الأكاديمية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('teacher.attendance.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-clipboard-check"></i> {{ __('الحضور والغياب') }}</a></li>
                    <li><a href="{{ route('teacher.grades.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-star"></i> {{ __('الدرجات') }}</a></li>
                    <li><a href="{{ route('teacher.homework.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.homework.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book-open"></i> {{ __('الواجبات') }}</a></li>
                    <li><a href="{{ route('teacher.behavior.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.behavior.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-shield"></i> {{ __('السلوك') }}</a></li>
                    <li><a href="{{ route('teacher.timetable.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.timetable.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar-alt"></i> {{ __('الجدول الدراسي') }}</a></li>
                    <li><a href="{{ route('teacher.quizzes.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.quizzes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-question-circle"></i> {{ __('الاختبارات') }}</a></li>
                    <li><a href="{{ route('teacher.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-alt"></i> {{ __('جدول الامتحانات') }}</a></li>
                    <li><a href="{{ route('teacher.files.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.files.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-folder-open"></i> {{ __('الملفات') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- التقارير --}}
            <li class="sidebar-group {{ request()->routeIs('teacher.weekly-plans.*', 'teacher.leave-requests.*', 'teacher.daily-reports.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('التقارير') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('teacher.weekly-plans.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.weekly-plans.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-tasks"></i> {{ __('الخطط الأسبوعية') }}</a></li>
                    <li><a href="{{ route('teacher.leave-requests.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.leave-requests.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-plane-departure"></i> {{ __('طلبات الإجازة') }}</a></li>
                    <li><a href="{{ route('teacher.daily-reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.daily-reports.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-clipboard-list"></i> {{ __('التقارير اليومية') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- التواصل --}}
            <li class="sidebar-group {{ request()->routeIs('messages.*', 'calendar.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('التواصل') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('messages.index') }}" class="sidebar-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-envelope"></i> {{ __('الرسائل') }}</a></li>
                    <li><a href="{{ route('calendar.index') }}" class="sidebar-nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar"></i> {{ __('التقويم') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- الموارد البشرية --}}
            <li class="sidebar-group {{ request()->routeIs('teacher.salaries.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الموارد البشرية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('teacher.salaries.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.salaries.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-money-check-alt"></i> {{ __('كشوف راتبي') }}</a></li>
                    <li><a href="{{ route('teacher.advances.index') }}" class="sidebar-nav-link {{ request()->routeIs('teacher.advances.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-hand-holding-usd"></i> {{ __('طلب سلفة مالي') }}</a></li>
                    </ul>
                </div>
            </li>

        @elseif ($role == 'student')
            <li><a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="18" height="18" style="margin-inline-end: 12px;"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM256 416c35.3 0 64-28.7 64-64c0-17.4-7-33.1-18.4-44.6L366 163.7c6-21.1-14.8-41.9-35.9-35.9L186.4 242.4C175 253.9 168 269.6 168 288c0 35.3 28.7 64 64 64zM232 288a24 24 0 1 0 48 0 24 24 0 1 0 -48 0z"/></svg> {{ __('لوحة التحكم') }}</a></li>

            {{-- الأكاديمية --}}
            <li class="sidebar-group {{ request()->routeIs('student.grades.*', 'student.homework.*', 'student.timetable.*', 'student.quizzes.*', 'student.exams.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الشؤون الأكاديمية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('student.grades.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.grades.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-star"></i> {{ __('الدرجات') }}</a></li>
                    <li><a href="{{ route('student.homework.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.homework.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book-open"></i> {{ __('الواجبات') }}</a></li>
                    <li><a href="{{ route('student.timetable.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.timetable.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar-alt"></i> {{ __('الجدول الدراسي') }}</a></li>
                    <li><a href="{{ route('student.quizzes.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.quizzes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-question-circle"></i> {{ __('الاختبارات') }}</a></li>
                    <li><a href="{{ route('student.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.exams.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-alt"></i> {{ __('جدول الامتحانات') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- الموارد --}}
            <li class="sidebar-group {{ request()->routeIs('student.library.*', 'student.files.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الموارد') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('student.library.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.library.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book-reader"></i> {{ __('المكتبة') }}</a></li>
                    <li><a href="{{ route('student.files.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.files.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-folder-open"></i> {{ __('الملفات') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- النقل --}}
            <li class="sidebar-group {{ request()->routeIs('student.transport.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('النقل المدرسي') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('student.transport.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.transport.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-bus"></i> {{ __('النقل المدرسي') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- التواصل --}}
            <li class="sidebar-group {{ request()->routeIs('messages.*', 'calendar.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('التواصل') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('messages.index') }}" class="sidebar-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-envelope"></i> {{ __('الرسائل') }}</a></li>
                    <li><a href="{{ route('calendar.index') }}" class="sidebar-nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar"></i> {{ __('التقويم') }}</a></li>
                    </ul>
                </div>
            </li>

        @elseif ($role == 'parent')
            <li><a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" tabindex="0"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="18" height="18" style="margin-inline-end: 12px;"><path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM288 96a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zM256 416c35.3 0 64-28.7 64-64c0-17.4-7-33.1-18.4-44.6L366 163.7c6-21.1-14.8-41.9-35.9-35.9L186.4 242.4C175 253.9 168 269.6 168 288c0 35.3 28.7 64 64 64zM232 288a24 24 0 1 0 48 0 24 24 0 1 0 -48 0z"/></svg> {{ __('لوحة التحكم') }}</a></li>

            {{-- المتابعة --}}
            <li class="sidebar-group {{ request()->routeIs('parent.grades.*', 'parent.attendance.*', 'parent.homework.*', 'parent.timetable.*', 'parent.quizzes.*', 'parent.exams.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('المتابعة') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('parent.grades.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.grades.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-star"></i> {{ __('الدرجات') }}</a></li>
                    <li><a href="{{ route('parent.attendance.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.attendance.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-clipboard-check"></i> {{ __('الحضور والغياب') }}</a></li>
                    <li><a href="{{ route('parent.homework.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.homework.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-book-open"></i> {{ __('الواجبات') }}</a></li>
                    <li><a href="{{ route('parent.timetable.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.timetable.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar-alt"></i> {{ __('الجدول الدراسي') }}</a></li>
                    <li><a href="{{ route('parent.quizzes.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.quizzes.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-question-circle"></i> {{ __('الاختبارات') }}</a></li>
                    <li><a href="{{ route('parent.exams.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.exams.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-alt"></i> {{ __('جدول الامتحانات') }}</a></li>
                    </ul>
                </div>
            </li>

            @if($school_type !== 'government')
            {{-- المالية --}}
            <li class="sidebar-group {{ request()->routeIs('parent.fees.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('الشؤون المالية') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('parent.fees.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.fees.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-file-invoice-dollar"></i> {{ __('الرسوم والفواتير') }}</a></li>
                    </ul>
                </div>
            </li>
            @endif

            {{-- التواصل --}}
            <li class="sidebar-group {{ request()->routeIs('parent.announcements.*', 'messages.*', 'calendar.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('التواصل') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('parent.announcements.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.announcements.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-bullhorn"></i> {{ __('الإعلانات') }}</a></li>
                    <li><a href="{{ route('messages.index') }}" class="sidebar-nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-envelope"></i> {{ __('الرسائل') }}</a></li>
                    <li><a href="{{ route('calendar.index') }}" class="sidebar-nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-calendar"></i> {{ __('التقويم') }}</a></li>
                    </ul>
                </div>
            </li>

            {{-- النقل --}}
            <li class="sidebar-group {{ request()->routeIs('parent.transport.*') ? '' : 'collapsed' }}">
                <button class="sidebar-group-toggle" onclick="toggleSidebarGroup(this)">
                    {{ __('النقل المدرسي') }}
                    <i class="fas fa-chevron-down group-chevron"></i>
                </button>
                <div class="sidebar-group-items">
                    <ul>
                    <li><a href="{{ route('parent.transport.index') }}" class="sidebar-nav-link {{ request()->routeIs('parent.transport.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-bus-alt"></i> {{ __('نقل الأبناء') }}</a></li>
                    </ul>
                </div>
            </li>
        @endif

        @auth
            <li class="sidebar-divider"></li>
            <li><a href="{{ route('profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" tabindex="0"><i class="fas fa-user-circle"></i> {{ __('ملفي الشخصي') }}</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                    @csrf
                    <a href="#" class="sidebar-nav-link sidebar-nav-logout" tabindex="0" role="button" onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-sign-out-alt"></i> {{ __('تسجيل الخروج') }}
                    </a>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}" class="sidebar-nav-link" tabindex="0"><i class="fas fa-sign-in-alt"></i> {{ __('تسجيل الدخول') }}</a></li>
        @endauth
    </ul>
    </nav>
</aside>
<div class="sidebar-overlay" id="sidebar-overlay"></div>

<script>
// Toggle sidebar collapsible groups
function toggleSidebarGroup(btn) {
    var group = btn.closest('.sidebar-group');
    group.classList.toggle('collapsed');
}

// Sidebar search filter
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('sidebarSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var query = this.value.toLowerCase().trim();
            var links = document.querySelectorAll('.sidebar-menu .sidebar-nav-link');
            var groups = document.querySelectorAll('.sidebar-group');

            if (!query) {
                links.forEach(function(link) { link.closest('li').style.display = ''; });
                groups.forEach(function(g) {
                    g.style.display = '';
                    if (!g.querySelector('.sidebar-nav-link.active')) {
                        g.classList.add('collapsed');
                    }
                });
                return;
            }

            links.forEach(function(link) {
                var text = link.textContent.toLowerCase();
                var li = link.closest('li');
                if (text.includes(query)) {
                    li.style.display = '';
                } else {
                    li.style.display = 'none';
                }
            });

            groups.forEach(function(g) {
                var items = g.querySelectorAll('.sidebar-group-items li');
                var hasVisible = false;
                items.forEach(function(item) {
                    if (item.style.display !== 'none') hasVisible = true;
                });
                if (hasVisible) {
                    g.classList.remove('collapsed');
                    g.style.display = '';
                } else {
                    g.style.display = 'none';
                }
            });
        });
    }
});
</script>
