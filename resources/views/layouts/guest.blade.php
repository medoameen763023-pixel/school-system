<!--
    تخطيط صفحات المصادقة (Guest Layout)
    تصميم Stitch - Split Screen مع Dark Glassmorphism
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'نظام إدارة المدرسة') }} — @yield('auth-title', __('تسجيل الدخول'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --auth-primary: #2dd4bf;
            --auth-primary-hover: #14b8a6;
            --auth-primary-dim: rgba(45,212,191,0.1);
            --auth-primary-glow: rgba(45,212,191,0.25);
            --auth-surface: rgba(255,255,255,0.03);
            --auth-border: rgba(255,255,255,0.1);
            --auth-text: #ffffff;
            --auth-text-secondary: rgba(255,255,255,0.65);
            --auth-muted: rgba(255,255,255,0.4);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            color: var(--auth-text);
            overflow-x: hidden;
            background: #080a0f;
        }



        /* ═══ SPLIT LAYOUT ═══ */
        .split-container {
            position: relative;
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* ═══ LEFT PANEL: Cinematic Visuals (55%) ═══ */
        .split-hero {
            display: none;
            position: relative;
            width: 55%;
            min-height: 100vh;
            overflow: hidden;
            align-items: center;
            justify-content: center;
        }
        @media (min-width: 1024px) {
            .split-hero { display: flex; }
        }

        .split-hero .hero-bg {
            position: absolute; inset: 0; z-index: 0;
        }
        .split-hero .hero-bg img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .split-hero .hero-bg::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to top left, #080a0f, rgba(8,10,15,0.8), transparent);
        }

        /* Floating Orbs */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            pointer-events: none;
        }

        /* Watermark */
        .hero-watermark {
            position: absolute; bottom: 32px; right: 48px; z-index: 5;
            opacity: 0.3;
            display: flex; align-items: center; gap: 8px;
            color: white; font-size: 0.7rem; font-weight: 700;
            letter-spacing: 0.15em; text-transform: uppercase;
            font-family: 'Inter', sans-serif;
        }

        /* ═══ RIGHT PANEL: Form (45%) ═══ */
        .split-form {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: #080a0f;
            position: relative;
            z-index: 10;
        }
        @media (min-width: 1024px) {
            .split-form { width: 45%; padding: 40px 60px; }
        }

        .form-inner {
            width: 100%;
            max-width: 440px;
            animation: fadeUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ═══ GLASS PANEL & INPUT ═══ */
        .glass-panel {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glass-input {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glass-input:focus {
            border-color: #2dd4bf;
            box-shadow: 0 0 0 2px rgba(45, 212, 191, 0.2);
            outline: none;
        }

        /* Auth Footer */
        .auth-footer {
            margin-top: 36px; text-align: center; font-size: 0.85rem; color: var(--auth-text-secondary);
            display: flex; flex-direction: column; gap: 12px;
        }
        .auth-footer a { color: var(--auth-primary); text-decoration: none; font-weight: 700; transition: color 0.2s; }
        .auth-footer a:hover { color: white; }
        .auth-credit { font-size: 0.8rem; color: var(--auth-muted); }
        .auth-credit a { color: var(--auth-muted); text-decoration: none; }
        .auth-credit a:hover { color: var(--auth-text); }

        /* Language Switcher */
        .lang-switcher {
            position: absolute; bottom: 28px;
            display: flex; gap: 16px;
            font-size: 0.75rem; font-family: 'Inter', sans-serif;
            color: rgba(255,255,255,0.35);
        }
        .lang-switcher button {
            background: none; border: none; cursor: pointer;
            color: inherit; font-family: inherit; font-size: inherit;
            transition: color 0.2s;
        }
        .lang-switcher button:hover, .lang-switcher button.active { color: white; }
        .lang-switcher .sep { color: rgba(255,255,255,0.1); }

        /* ═══ RESPONSIVE ═══ */
        @media (max-width: 1023px) {
            .split-form { min-height: 100vh; }
        }
    </style>
</head>
<body class="text-on-surface selection:bg-primary-container selection:text-on-primary-container">

    @php
        $frontSettings = \App\Models\FrontSetting::all()->keyBy('key');
        $heroImage = isset($frontSettings['hero_image']) && $frontSettings['hero_image']->value ? asset($frontSettings['hero_image']->value) : asset('assets/images/school_moody_building.png');
    @endphp

    <main class="split-container">

        <!-- ═══ LEFT PANEL: Cinematic Visuals (55%) ═══ -->
        <section class="split-hero">
            <!-- Background Image -->
            <div class="hero-bg">
                <img src="{{ $heroImage }}" alt="School Campus">
                <div class="absolute inset-0 bg-gradient-to-tr from-[#080a0f] via-[#080a0f]/80 to-transparent"></div>
            </div>

            <!-- Background Orbs -->
            <div class="orb w-[400px] h-[400px] bg-teal-500/10 -top-[10%] -left-[10%]"></div>
            <div class="orb w-[300px] h-[300px] bg-amber-400/10 bottom-[10%] right-[10%]"></div>

            <!-- Floating Content -->
            <div class="relative z-10 w-full px-12 space-y-8">
                <div class="flex items-center gap-4 mb-12">
                    <div class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center text-on-primary shadow-lg shadow-teal-500/20">
                        <i class="fas fa-school text-4xl"></i>
                    </div>
                    <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                        <h1 class="text-3xl xl:text-4xl font-black text-white tracking-tight leading-tight">{{ config('app.name', 'نظام إدارة المدرسة') }}</h1>
                        <p class="text-slate-400 text-lg">{{ __('مستقبل التعليم الرقمي المتكامل') }}</p>
                    </div>
                </div>

                <!-- Bento Grid Stats -->
                <div class="grid grid-cols-2 gap-4 max-w-xl">
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 flex flex-col gap-2 transform hover:scale-105 transition-transform duration-500">
                        <i class="fas fa-users text-primary text-3xl"></i>
                        <span class="text-2xl font-bold text-white font-['Inter']">+500</span>
                        <span class="text-slate-400 text-sm">{{ __('طالب مسجل') }}</span>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 flex flex-col gap-2 transform hover:scale-105 transition-transform duration-500 delay-75">
                        <i class="fas fa-chalkboard-teacher text-secondary text-3xl"></i>
                        <span class="text-2xl font-bold text-white font-['Inter']">+50</span>
                        <span class="text-slate-400 text-sm">{{ __('معلم متميز') }}</span>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 flex flex-col gap-2 transform hover:scale-105 transition-transform duration-500 delay-150">
                        <i class="fas fa-chalkboard text-tertiary-container text-3xl"></i>
                        <span class="text-2xl font-bold text-white font-['Inter']">+20</span>
                        <span class="text-slate-400 text-sm">{{ __('فصل دراسي') }}</span>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border border-white/5 flex flex-col gap-2 transform hover:scale-105 transition-transform duration-500 delay-200">
                        <i class="fas fa-star text-green-400 text-3xl"></i>
                        <span class="text-2xl font-bold text-white font-['Inter']">98%</span>
                        <span class="text-slate-400 text-sm">{{ __('نسبة الرضا') }}</span>
                    </div>
                </div>
            </div>

            <!-- Watermark -->
            <div class="hero-watermark">
                <i class="fas fa-shield-alt text-white text-base"></i>
                <span>Secure Academic Portal</span>
            </div>
        </section>

        <!-- ═══ RIGHT PANEL: Form (45%) ═══ -->
        <section class="split-form">
            <!-- Mobile Logo -->
            <div class="lg:hidden mb-10 flex flex-col items-center gap-4">
                <div class="w-14 h-14 bg-primary-container rounded-xl flex items-center justify-center text-on-primary">
                    <i class="fas fa-school text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white">{{ config('app.name', 'نظام إدارة المدرسة') }}</h2>
            </div>

            <div class="form-inner space-y-8">
                <!-- Header -->
                <div class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }} space-y-3">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full glass-panel border border-white/10 mb-2">
                        <i class="fas fa-pen-nib text-primary text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-black text-white leading-tight">@yield('auth-title', __('مرحباً بعودتك'))</h2>
                    <p class="text-slate-400">@yield('auth-subtitle', __('أدخل بياناتك للوصول إلى حسابك'))</p>
                </div>

                <!-- Dynamic Content (Form) -->
                <div>
                    {{ $slot ?? '' }}
                    @yield('content')
                </div>

                <!-- Footer Links -->
                <div class="auth-footer">
                    <div class="pt-6 border-t border-white/5 text-center">
                        <p class="text-slate-500 text-sm">
                            <a href="{{ url('/') }}" class="text-white hover:text-primary transition-colors font-bold">
                                <i class="fas fa-arrow-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}" style="margin-inline-end:4px;"></i>
                                {{ __('العودة للرئيسية') }}
                            </a>
                        </p>
                    </div>
                    <div class="auth-credit">
                        تطوير <a href="https://www.facebook.com/share/1EaczVNMj8/" target="_blank"><strong>محمد أمين الجراش</strong></a>
                    </div>
                </div>
            </div>

            <!-- Language Switcher -->
            <div class="lang-switcher">
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'active text-primary font-bold' : 'hover:text-white' }}" style="text-decoration: none;">English</a>
                <span class="sep">|</span>
                <a href="{{ route('lang.switch', 'ar') }}" class="{{ app()->getLocale() == 'ar' ? 'active text-primary font-bold' : 'hover:text-white' }}" style="text-decoration: none;">العربية</a>
            </div>
        </section>

    </main>
</body>
</html>
