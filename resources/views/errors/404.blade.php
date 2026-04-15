{{-- صفحة خطأ 404 (الصفحة غير موجودة) --}}
@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-black text-amber-500">404</h1>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
            {{ __('Page Not Found') }}
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-8">
            {{ __('The page you are looking for does not exist or has been moved.') }}
        </p>
        <a href="{{ url('/dashboard') }}"
           class="inline-flex items-center px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold rounded-lg shadow-md transition duration-300">
            <svg class="w-5 h-5 me-2 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __('Back to Dashboard') }}
        </a>
    </div>
</div>
@endsection
