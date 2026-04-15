<!--
    ملف الترويسة العام (Header Layout)
    يحتوي على علامات meta، ربط ملفات CSS (الأنماط الرئيسية، RTL/LTR، لوحة التحكم)،
    مكتبة Chart.js، خطوط Google، Font Awesome، وسكريبتات الوضع الداكن.
-->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'School Management System') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css') }}">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/' . (app()->getLocale() == 'ar' ? 'rtl' : 'ltr') . '.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar-redesign.css') }}?v={{ filemtime(public_path('css/sidebar-redesign.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/custom-dashboard.css') }}?v={{ filemtime(public_path('css/custom-dashboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-crud.css') }}">
    <link rel="stylesheet" href="{{ asset('css/enhanced-design.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-pro.css') }}?v={{ filemtime(public_path('css/dashboard-pro.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-responsive.css') }}?v={{ filemtime(public_path('css/mobile-responsive.css')) }}">
    
    <!-- Unified Glassmorphism Dashboard Style -->
    <link rel="stylesheet" href="{{ asset('css/glass-dashboard.css') }}?v={{ time() }}">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}">
    <!-- Dark Mode JS -->
    <script src="{{ asset('assets/js/dark-mode.js') }}"></script>
    <script src="{{ asset('assets/js/charts.js') }}"></script>
    
    <div class="wrapper">
