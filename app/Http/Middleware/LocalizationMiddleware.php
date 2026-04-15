<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * طبقة حماية التعدد اللغوي - LocalizationMiddleware
 * 
 * تضبط لغة التطبيق في كل طلب بناءً على اللغة المحفوظة في الجلسة (Session).
 * عند تغيير اللغة عبر /lang/{locale}، يتم حفظها في الجلسة.
 * هذا الـ Middleware يقرأ الجلسة ويطبق اللغة على كل طلب لاحق.
 * 
 * مسار العمل:
 * 1. المستخدم يضغط زر [عربي/EN]
 * 2. المسار /lang/{locale} يحفظ 'ar' أو 'en' في Session
 * 3. هذا الـ Middleware يقرأ Session ويضبط App::setLocale()
 * 4. دالة __('key') تعرض النص بالعربية أو الإنجليزية تلقائياً
 */
class LocalizationMiddleware
{
    /**
     * معالجة الطلب وضبط لغة التطبيق.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // إذا كانت اللغة محفوظة في الجلسة، يتم تطبيقها
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }

        return $next($request);
    }
}
