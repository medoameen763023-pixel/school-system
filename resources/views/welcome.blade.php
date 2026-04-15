<!--
    الصفحة الرئيسية - تصميم Stitch Dark Glassmorphism 
    School Management System - Stitch Design
-->
<!DOCTYPE html>
<html class="dark" dir="rtl" lang="ar">
<head>
    @php
        $frontSettings = \App\Models\FrontSetting::all()->keyBy('key');
        $dbFeatures = isset($frontSettings['features']) ? json_decode($frontSettings['features']->value, true) : [];
        if (!is_array($dbFeatures)) $dbFeatures = [];
        $heroImage = isset($frontSettings['hero_image']) && $frontSettings['hero_image']->value ? asset($frontSettings['hero_image']->value) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuCXDaTS86SixAkOVRKKxR4_GYkBMJSLOLCGgTyl6WZuThT-g7de0OSmWwBfBnhcHhjcGtX8NGJvnNt_9MrM3NCJq5efJ-MVjeEvCT97pAmTiGlptM2ZsZSswlg3bq69S3RunP-QGTn7b1NboUgS-QU3MutjuChe8YNQr3LbHPvG7c4eyoQ-FCUW1q8XMym6_-WuGxBBv--ap23kflDdvFKpmR5Wq_hDO1HkVemaXhfXVCAJzo9AyOeDnX3rcj3HJa_gbH23_0d1T6g';
    @endphp
    <meta charset="UTF-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>{{ config('app.name', 'نظام إدارة المدرسة') }}</title>
    <meta name="description" content="نظام متكامل لإدارة العملية التعليمية بأحدث التقنيات"/>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet"/>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}"/>
    <style>
        body {
            font-family: "Cairo", sans-serif;
            background-color: #0a0f1e;
        }
        .glass {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hero-bg {
            background-image: linear-gradient(rgba(10, 15, 30, 0.7), rgba(10, 15, 30, 0.9)), url('{{ $heroImage }}');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }
        
        /* Navbar Transitions */
        .navbar-scrolled {
            background: rgba(15, 23, 42, 0.85) !important;
            border-color: rgba(255,255,255,0.1) !important;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important;
        }

        /* Hover Lift for Cards */
        .hover-lift {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: rgba(45, 212, 191, 0.3);
        }

        /* Reveal Animations */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        .counter-num {
            font-family: 'Inter', sans-serif;
        }
        
        /* Mobile Menu */
        .mobile-menu {
            display: none; position: fixed; inset: 0; z-index: 1001;
            background: rgba(10,15,30,0.97);
            backdrop-filter: blur(30px);
            flex-direction: column; align-items: center; justify-content: center; gap: 18px;
        }
        .mobile-menu.open { display: flex; }
    </style>
</head>
<body class="text-slate-100 overflow-x-hidden">

<!-- ═══ FIXED BACKGROUND ═══ -->
<div class="fixed inset-0 hero-bg -z-10"></div>

<!-- ═══ TOP NAVBAR ═══ -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 flex justify-between items-center px-6 md:px-8 py-3 rounded-none md:rounded-full md:mt-4 mx:px-auto mx-auto max-w-6xl glass font-medium transition-all duration-300">
    <a href="{{ url('/') }}" class="flex items-center gap-2 no-underline">
        <i class="fas fa-school text-teal-400 text-3xl"></i>
        <span class="text-xl md:text-2xl font-black text-teal-400 font-['Cairo']">{{ config('app.name', 'نظام إدارة المدارس') }}</span>
    </a>
    <div class="hidden lg:flex items-center gap-8">
        <a class="text-teal-400 border-b-2 border-teal-400 pb-1 hover:text-teal-300 hover:bg-slate-800/50 transition-all scale-95 active:scale-90 duration-200 no-underline" href="#">الرئيسية</a>
        <a class="text-slate-300 hover:text-teal-300 hover:bg-slate-800/50 transition-all scale-95 active:scale-90 duration-200 no-underline" href="#features">المميزات</a>
        <a class="text-slate-300 hover:text-teal-300 hover:bg-slate-800/50 transition-all scale-95 active:scale-90 duration-200 no-underline" href="#stats">الإحصائيات</a>
        <a class="text-slate-300 hover:text-teal-300 hover:bg-slate-800/50 transition-all scale-95 active:scale-90 duration-200 no-underline" href="#roles">الأدوار</a>
        <a class="text-slate-300 hover:text-teal-300 hover:bg-slate-800/50 transition-all scale-95 active:scale-90 duration-200 no-underline" href="#contact">تواصل معنا</a>
    </div>
    <div class="flex items-center gap-3">
        <!-- Language Switcher -->
        <div class="flex items-center gap-1 border border-white/10 rounded-full p-1 glass">
            <a href="{{ route('lang.switch', 'ar') }}" class="px-3 py-1 rounded-full text-sm font-bold transition-all no-underline {{ app()->getLocale() == 'ar' ? 'bg-teal-400 text-teal-950' : 'text-slate-300 hover:text-white' }}">عربي</a>
            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-full text-sm font-bold transition-all no-underline {{ app()->getLocale() == 'en' ? 'bg-teal-400 text-teal-950' : 'text-slate-300 hover:text-white' }}">EN</a>
        </div>
        <a href="{{ route('front.admission.create') }}" class="hidden md:inline-block px-6 py-2 border border-teal-400/50 text-teal-400 rounded-full hover:bg-teal-400/10 transition-all font-bold no-underline">القبول الإلكتروني</a>
        @auth
            <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-white text-slate-900 rounded-full flex items-center gap-2 font-bold hover:bg-slate-100 transition-all no-underline">
                <span>لوحة التحكم</span>
                <i class="fas fa-arrow-left"></i>
            </a>
        @else
            <a href="{{ route('login') }}" class="px-6 py-2 bg-white text-slate-900 rounded-full flex items-center gap-2 font-bold hover:bg-slate-100 transition-all no-underline">
                <span>تسجيل الدخول</span>
                <i class="fas fa-arrow-left"></i>
            </a>
        @endauth
        <button class="lg:hidden text-white text-2xl p-1" onclick="document.getElementById('mobileMenu').classList.add('open')">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<!-- ═══ Mobile Menu ═══ -->
<div class="mobile-menu" id="mobileMenu">
    <button class="absolute top-6 left-6 text-white text-3xl" onclick="this.parentElement.classList.remove('open')">
        <i class="fas fa-times"></i>
    </button>
    <a href="#" onclick="this.parentElement.classList.remove('open')">الرئيسية</a>
    <a href="#features" onclick="this.parentElement.classList.remove('open')">المميزات</a>
    <a href="#stats" onclick="this.parentElement.classList.remove('open')">الإحصائيات</a>
    <a href="#roles" onclick="this.parentElement.classList.remove('open')">الأدوار</a>
    <a href="#contact" onclick="this.parentElement.classList.remove('open')">تواصل معنا</a>
    <a href="{{ route('front.admission.create') }}" onclick="this.parentElement.classList.remove('open')">
        <i class="fas fa-file-alt text-base align-middle ml-1"></i> القبول الإلكتروني
    </a>
    <div class="flex gap-4 mt-6">
        <a href="{{ route('lang.switch', 'ar') }}" class="px-4 py-2 border border-white/20 rounded-full {{ app()->getLocale() == 'ar' ? 'bg-teal-400 text-teal-950' : 'text-white' }}">عربي</a>
        <a href="{{ route('lang.switch', 'en') }}" class="px-4 py-2 border border-white/20 rounded-full {{ app()->getLocale() == 'en' ? 'bg-teal-400 text-teal-950' : 'text-white' }}">English</a>
    </div>
</div>

<!-- ═══ HERO SECTION ═══ -->
<section class="min-h-screen flex items-center px-6 md:px-20 pt-24 pb-32 relative">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <!-- Right Content -->
        <div class="order-1 md:order-2 space-y-8 reveal">
            <div class="inline-flex items-center gap-2 glass px-5 py-2 rounded-full border-teal-400/30">
                <i class="fas fa-star text-amber-400 text-sm"></i>
                <span class="text-teal-400 font-bold text-sm tracking-wide">{{ $frontSettings['hero_subtitle']->value ?? 'نصمم مستقبل التعليم من أجلك' }}</span>
            </div>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-black leading-[1.2] text-white">
                {{ $frontSettings['hero_title']->value ?? 'مرحباً بكم،' }} <br/>
                <span class="text-teal-400">نظامكم الذكي</span> <br/>
                لإدارة المدرسة
            </h1>
            <p class="text-lg text-slate-300 max-w-lg leading-relaxed mix-blend-screen opacity-90">
                منصة تعليمية متكاملة تربط بين الإدارة، المعلمين، الطلاب وأولياء الأمور في بيئة رقمية آمنة وذكية.
            </p>
            <div class="flex flex-wrap gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-white text-slate-900 rounded-full flex items-center gap-3 font-black text-lg group hover:bg-teal-400 hover:text-teal-950 transition-all duration-300 no-underline shadow-xl shadow-white/5">
                        <span>لوحة التحكم</span>
                        <div class="bg-slate-900 text-white rounded-full p-2 flex items-center justify-center group-hover:bg-white group-hover:text-teal-600 transition-all">
                            <i class="fas fa-arrow-left text-sm"></i>
                        </div>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-slate-900 rounded-full flex items-center gap-3 font-black text-lg group hover:bg-teal-400 hover:text-teal-950 transition-all duration-300 no-underline shadow-xl shadow-white/5">
                        <span>ابدأ الآن</span>
                        <div class="bg-slate-900 text-white rounded-full p-2 flex items-center justify-center group-hover:bg-white group-hover:text-teal-600 transition-all">
                            <i class="fas fa-arrow-left text-sm"></i>
                        </div>
                    </a>
                @endauth
                <a href="{{ route('front.admission.create') }}" class="px-8 py-4 glass text-white rounded-full font-bold hover:bg-white/10 transition-all no-underline">تقديم طلب تسجيل</a>
            </div>
        </div>

        <!-- Left Visual Card -->
        <div class="order-2 md:order-1 relative reveal reveal-delay-2">
            <div class="glass p-4 rounded-xl rotate-3 transform hover:rotate-0 transition-transform duration-500 shadow-2xl">
                <img alt="Modern School Dashboard Interface" class="rounded-lg w-full aspect-video object-cover" src="{{ asset('assets/images/dashboard-mockup.png') }}"/>
                <div class="absolute -bottom-6 -left-6 glass p-6 rounded-lg max-w-[240px] shadow-2xl border-teal-500/30">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-3 h-3 bg-teal-400 rounded-full animate-pulse"></div>
                        <span class="text-xs text-teal-400 font-bold uppercase tracking-widest">تحديثات مباشرة</span>
                    </div>
                    <p class="text-white text-sm font-bold mb-3 leading-tight">تم تحديث سجل حضور الطلاب للصف العاشر أ بنجاح</p>
                    <a href="{{ route('login') }}" class="text-xs text-teal-400 font-bold flex items-center gap-1 hover:underline no-underline">
                        عرض التفاصيل <i class="fas fa-arrow-left text-xs align-middle"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Glass Dock Bar -->
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 w-[95%] md:w-auto z-10 reveal reveal-delay-3">
        <div class="glass rounded-3xl md:rounded-full px-8 py-4 flex flex-col md:flex-row justify-center items-center gap-6 md:gap-10">
            <div class="flex items-center gap-3">
                <i class="fas fa-info-circle text-teal-400 text-xl"></i>
                <span class="text-slate-300 font-medium">إحصائيات سريعة:</span>
            </div>
            <div class="flex flex-wrap gap-2">
                <div class="px-4 py-2 glass rounded-full flex items-center gap-2 text-white text-sm font-medium border-white/5 hover:bg-teal-400/20 transition-all cursor-default">
                    <i class="fas fa-users text-teal-400 text-lg"></i>
                    <span>الطلاب</span>
                </div>
                <div class="px-4 py-2 glass rounded-full flex items-center gap-2 text-white text-sm font-medium border-white/5 hover:bg-teal-400/20 transition-all cursor-default">
                    <i class="fas fa-chalkboard-teacher text-teal-400 text-lg"></i>
                    <span>المعلمون</span>
                </div>
                <div class="px-4 py-2 glass rounded-full flex items-center gap-2 text-white text-sm font-medium border-white/5 hover:bg-teal-400/20 transition-all cursor-default">
                    <i class="fas fa-chalkboard text-teal-400 text-lg"></i>
                    <span>الفصول</span>
                </div>
                <div class="px-4 py-2 glass rounded-full flex items-center gap-2 text-white text-sm font-medium border-white/5 hover:bg-teal-400/20 transition-all cursor-default">
                    <i class="fas fa-star text-teal-400 text-lg"></i>
                    <span>الدرجات</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ FEATURES SECTION ═══ -->
<section class="py-24 px-6 md:px-20" id="features">
    <div class="container mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
        <div class="lg:col-span-4 space-y-6 reveal">
            <span class="text-teal-400 font-black tracking-[0.2em] text-sm uppercase">المميزات</span>
            <h2 class="text-4xl md:text-5xl font-bold text-white leading-tight">حلول رقمية مبتكرة <br/> للمدارس العصرية</h2>
            <p class="text-slate-400 text-lg leading-relaxed">
                نقدم مجموعة متكاملة من الأدوات التقنية التي تسهل العملية التعليمية والإدارية، مع ضمان أعلى مستويات الكفاءة والخصوصية.
            </p>
            <a href="#roles" class="flex items-center gap-2 text-teal-400 font-bold group no-underline">
                استكشف جميع المميزات
                <i class="fas fa-arrow-left group-hover:-translate-x-2 transition-transform"></i>
            </a>
        </div>
        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
            @if(count($dbFeatures) > 0)
                @foreach($dbFeatures as $idx => $feature)
                    <div class="glass p-8 rounded-xl hover-lift group reveal reveal-delay-{{ ($idx % 4) + 1 }}">
                        <div class="w-14 h-14 bg-teal-400/10 rounded-full flex items-center justify-center mb-6 border border-teal-400/20 group-hover:scale-110 transition-transform">
                            <i class="fas fa-star text-teal-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">{{ $feature['title'] ?? '' }}</h3>
                        <p class="text-slate-400 leading-relaxed">{{ $feature['description'] ?? '' }}</p>
                    </div>
                @endforeach
            @else
                <div class="glass p-8 rounded-xl hover-lift group reveal reveal-delay-1">
                    <div class="w-14 h-14 bg-teal-400/10 rounded-full flex items-center justify-center mb-6 border border-teal-400/20 group-hover:scale-110 transition-transform">
                        <i class="fas fa-fingerprint text-teal-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">الحضور الذكي</h3>
                    <p class="text-slate-400 leading-relaxed">نظام متطور لتتبع الحضور والغياب لحظياً مع إشعارات فورية لأولياء الأمور.</p>
                </div>
                <div class="glass p-8 rounded-xl hover-lift group reveal reveal-delay-2">
                    <div class="w-14 h-14 bg-amber-400/10 rounded-full flex items-center justify-center mb-6 border border-amber-400/20 group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line text-amber-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">التقارير المتقدمة</h3>
                    <p class="text-slate-400 leading-relaxed">تحليلات دقيقة لمستوى الطلاب الأكاديمي وسلوكهم مع رسوم بيانية تفصيلية.</p>
                </div>
                <div class="glass p-8 rounded-xl hover-lift group reveal reveal-delay-3">
                    <div class="w-14 h-14 bg-teal-400/10 rounded-full flex items-center justify-center mb-6 border border-teal-400/20 group-hover:scale-110 transition-transform">
                        <i class="fas fa-comments text-teal-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">الرسائل المباشرة</h3>
                    <p class="text-slate-400 leading-relaxed">قنوات تواصل مباشرة وسهلة بين المعلمين والإدارة وأولياء الأمور في مكان واحد.</p>
                </div>
                <div class="glass p-8 rounded-xl hover-lift group reveal reveal-delay-4">
                    <div class="w-14 h-14 bg-amber-400/10 rounded-full flex items-center justify-center mb-6 border border-amber-400/20 group-hover:scale-110 transition-transform">
                        <i class="fas fa-book-open text-amber-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">المكتبة الرقمية</h3>
                    <p class="text-slate-400 leading-relaxed">الوصول السهل للمناهج الدراسية، الاختبارات، والمصادر التعليمية الإضافية.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- ═══ STATISTICS SECTION ═══ -->
<section class="py-20 bg-slate-950/40 border-y border-white/5" id="stats">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="glass p-10 rounded-xl text-center border-white/5 hover-lift reveal">
                <span class="font-['Inter'] text-4xl md:text-5xl font-black text-teal-400 block mb-2 counter-num" data-target="500">0</span>
                <p class="text-slate-300 font-bold">طالب مسجل</p>
            </div>
            <div class="glass p-10 rounded-xl text-center border-white/5 hover-lift reveal reveal-delay-1">
                <span class="font-['Inter'] text-4xl md:text-5xl font-black text-amber-400 block mb-2 counter-num" data-target="50">0</span>
                <p class="text-slate-300 font-bold">معلم متميز</p>
            </div>
            <div class="glass p-10 rounded-xl text-center border-white/5 hover-lift reveal reveal-delay-2">
                <span class="font-['Inter'] text-4xl md:text-5xl font-black text-teal-400 block mb-2 counter-num" data-target="20">0</span>
                <p class="text-slate-300 font-bold">فصل دراسي</p>
            </div>
            <div class="glass p-10 rounded-xl text-center border-white/5 hover-lift reveal reveal-delay-3">
                <span class="font-['Inter'] text-4xl md:text-5xl font-black text-amber-400 block mb-2 counter-num" data-target="98">0</span>
                <p class="text-slate-300 font-bold">نسبة الرضا</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══ ROLES SECTION ═══ -->
<section class="py-24 px-6 md:px-20" id="roles">
    <div class="container mx-auto">
        <div class="text-center mb-16 reveal">
            <h2 class="text-4xl font-bold text-white mb-4">لكل دور... تجربة مخصصة</h2>
            <p class="text-slate-400 max-w-2xl mx-auto text-lg hover-lift">صممنا النظام ليناسب احتياجات كل فرد في المنظومة التعليمية بواجهات بسيطة ووظائف فعالة.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Manager -->
            <div class="glass p-8 rounded-xl flex flex-col items-center text-center group hover:bg-teal-400/5 transition-all hover-lift reveal shrink-0">
                <div class="w-20 h-20 bg-teal-400 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-teal-400/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-shield text-slate-900 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">المدير</h3>
                <p class="text-slate-400 mb-6 text-sm">إدارة كاملة للمدرسة، المعلمين، الميزانية، والقرارات الاستراتيجية المدعومة بالبيانات.</p>
                <ul class="text-right w-full space-y-2 text-sm text-slate-300 list-none p-0">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> تقارير شاملة</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> إدارة الموارد البشرية</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> رقابة مالية</li>
                </ul>
            </div>
            <!-- Teacher -->
            <div class="glass p-8 rounded-xl flex flex-col items-center text-center group hover:bg-amber-400/5 transition-all hover-lift reveal reveal-delay-1 shrink-0">
                <div class="w-20 h-20 bg-amber-400 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-amber-400/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-chalkboard-teacher text-slate-900 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">المعلم</h3>
                <p class="text-slate-400 mb-6 text-sm">تنظيم الدروس، رصد الدرجات، ومتابعة أداء الطلاب الأكاديمي بكل يسر وسهولة.</p>
                <ul class="text-right w-full space-y-2 text-sm text-slate-300 list-none p-0">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> دفتر الدرجات الرقمي</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> تحضير الدروس</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> تواصل مع أولياء الأمور</li>
                </ul>
            </div>
            <!-- Parent -->
            <div class="glass p-8 rounded-xl flex flex-col items-center text-center group hover:bg-teal-400/5 transition-all hover-lift reveal reveal-delay-2 shrink-0">
                <div class="w-20 h-20 bg-teal-400 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-teal-400/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-users text-slate-900 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">ولي الأمر</h3>
                <p class="text-slate-400 mb-6 text-sm">متابعة لحظية لمستوى الأبناء، الحضور، الغياب، والرسوم الدراسية من هاتفك.</p>
                <ul class="text-right w-full space-y-2 text-sm text-slate-300 list-none p-0">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> إشعارات فورية</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> دفع الرسوم إلكترونياً</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-teal-400 text-sm"></i> جدول الاختبارات</li>
                </ul>
            </div>
            <!-- Student -->
            <div class="glass p-8 rounded-xl flex flex-col items-center text-center group hover:bg-amber-400/5 transition-all hover-lift reveal reveal-delay-3 shrink-0">
                <div class="w-20 h-20 bg-amber-400 rounded-full flex items-center justify-center mb-6 shadow-lg shadow-amber-400/20 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-graduate text-slate-900 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">الطالب</h3>
                <p class="text-slate-400 mb-6 text-sm">بيئة تعليمية محفزة للوصول للمصادر، حل الواجبات، ومتابعة الإنجازات الشخصية.</p>
                <ul class="text-right w-full space-y-2 text-sm text-slate-300 list-none p-0">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> المحاضرات الرقمية</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> تسليم الواجبات</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-amber-400 text-sm"></i> ملف الإنجاز</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ═══ CTA SECTION ═══ -->
<section class="py-24 px-6 md:px-20">
    <div class="container mx-auto">
        <div class="glass p-12 md:p-20 rounded-2xl relative overflow-hidden text-center border-teal-500/20 hover-lift reveal shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-400/20 blur-[100px] -z-10 animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-amber-400/10 blur-[100px] -z-10 animate-pulse"></div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6">ابدأ رحلتك التعليمية اليوم</h2>
            <p class="text-slate-300 text-xl max-w-2xl mx-auto mb-10">
                انضم إلى أكثر من 100 مدرسة رائدة تستخدم نظامنا لتطوير تجربتها التعليمية.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('front.admission.create') }}" class="px-10 py-5 bg-teal-400 text-teal-950 rounded-full font-black text-lg md:text-xl hover:bg-teal-300 transition-all shadow-xl shadow-teal-400/20 no-underline hover:scale-105 active:scale-95 inline-block">اطلب نسخة تجريبية</a>
                <a href="#contact" class="px-10 py-5 glass text-white rounded-full font-black text-lg md:text-xl border-white/10 hover:bg-white/5 transition-all no-underline hover:scale-105 active:scale-95 inline-block">تواصل مع المبيعات</a>
            </div>
        </div>
    </div>
</section>

<!-- ═══ FOOTER ═══ -->
<footer class="bg-slate-950/80 backdrop-blur-lg border-t border-slate-800 w-full py-12 px-6 flex flex-col items-center" id="contact">
    <div class="container auto mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
        <div class="space-y-6">
            <div class="flex items-center gap-2">
                <i class="fas fa-school text-teal-400 text-3xl"></i>
                <span class="text-xl font-bold text-teal-400">{{ config('app.name', 'نظام إدارة المدارس') }}</span>
            </div>
            <p class="text-slate-400 leading-relaxed font-['Cairo'] text-sm">
                {{ $frontSettings['about_text']->value ?? 'نحن نسعى لتمكين المؤسسات التعليمية من خلال التكنولوجيا المتقدمة لخلق مستقبل أفضل للأجيال القادمة.' }}
            </p>
            <div class="flex gap-4">
                <a class="w-10 h-10 glass rounded-full flex items-center justify-center text-teal-400 hover:bg-teal-400 hover:text-white transition-all no-underline shrink-0" href="#">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="w-10 h-10 glass rounded-full flex items-center justify-center text-teal-400 hover:bg-teal-400 hover:text-white transition-all no-underline shrink-0" href="#">
                    <i class="fab fa-twitter"></i>
                </a>
                <a class="w-10 h-10 glass rounded-full flex items-center justify-center text-teal-400 hover:bg-teal-400 hover:text-white transition-all no-underline shrink-0" href="#">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
        <div class="space-y-6">
            <h4 class="text-white font-bold text-lg">روابط سريعة</h4>
            <ul class="space-y-3 font-['Cairo'] text-sm list-none p-0">
                <li><a class="text-slate-400 hover:text-teal-400 transition-colors no-underline" href="#features">سياسة الخصوصية</a></li>
                <li><a class="text-slate-400 hover:text-teal-400 transition-colors no-underline" href="#roles">الشروط والأحكام</a></li>
                <li><a class="text-slate-400 hover:text-teal-400 transition-colors no-underline" href="{{ route('front.admission.create') }}">الدعم الفني</a></li>
            </ul>
        </div>
        <div class="space-y-6">
            <h4 class="text-white font-bold text-lg">تواصل معنا</h4>
            <ul class="space-y-3 font-['Cairo'] text-sm list-none p-0">
                <li class="flex items-center gap-3 text-slate-400">
                    <i class="fas fa-envelope text-teal-400"></i>
                    <span>{{ $frontSettings['contact_email']->value ?? 'info@schoolsystem.edu' }}</span>
                </li>
                <li class="flex items-center gap-3 text-slate-400">
                    <i class="fas fa-phone text-teal-400"></i>
                    <span dir="ltr">{{ $frontSettings['contact_phone']->value ?? '+966 500 000 000' }}</span>
                </li>
                <li class="flex items-center gap-3 text-slate-400">
                    <i class="fas fa-map-marker-alt text-teal-400"></i>
                    <span>{{ $frontSettings['contact_address']->value ?? 'الرياض، المملكة العربية السعودية' }}</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="w-full border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-6 opacity-80 hover:opacity-100 container mx-auto">
        <p class="text-slate-400 font-['Cairo'] text-sm m-0">© 2024 نظام إدارة المدارس. جميع الحقوق محفوظة</p>
        <p class="text-slate-400 font-['Cairo'] text-sm m-0">تم التطوير بواسطة <span class="text-teal-400 font-bold">فريق التقنية الذكية</span></p>
    </div>
</footer>

<!-- ═══ JavaScript ═══ -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if(window.scrollY > 60) {
            navbar.classList.add('navbar-scrolled', 'py-2');
            navbar.classList.remove('py-3');
        } else {
            navbar.classList.remove('navbar-scrolled', 'py-2');
            navbar.classList.add('py-3');
        }
    });

    // Reveal Animation
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                revealObs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

    // Counter Animation
    const counterObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const el = e.target;
                const target = +el.dataset.target;
                let current = 0;
                const duration = 1500;
                const step = Math.max(1, Math.ceil(target / (duration / 25)));
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) { current = target; clearInterval(timer); }
                    el.textContent = (target >= 100 ? '+' : '') + current;
                    if (target === 98) el.textContent = '%' + current;
                }, 25);
                counterObs.unobserve(el);
            }
        });
    }, { threshold: 0.5 });
    document.querySelectorAll('.counter-num').forEach(el => counterObs.observe(el));

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                document.getElementById('mobileMenu').classList.remove('open');
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>
</body>
</html>
