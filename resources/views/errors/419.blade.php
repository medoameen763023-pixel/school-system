{{-- صفحة خطأ 419 (انتهت صلاحية الجلسة) --}}
@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-black text-orange-500">419</h1>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">
            {{ __('Session Expired') }}
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-8">
            {{ __('Your session has expired. Please refresh the page and try again.') }}
        </p>
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold rounded-lg shadow-md transition duration-300">
            <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            {{ __('Refresh Page') }}
        </a>
    </div>
</div>
@endsection
