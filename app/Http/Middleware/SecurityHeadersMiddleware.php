<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * طبقة حماية الرؤوس الأمنية - SecurityHeadersMiddleware
 * 
 * تضيف رؤوس HTTP أمنية لكل استجابة لحماية التطبيق من هجمات شائعة.
 * تُطبّق تلقائياً على جميع الطلبات.
 * 
 * الرؤوس المُضافة:
 * - X-Frame-Options: يمنع تضمين الموقع في iframe (حماية من Clickjacking)
 * - X-XSS-Protection: تفعيل حماية XSS في المتصفح
 * - X-Content-Type-Options: منع تخمين نوع المحتوى (MIME sniffing)
 * - Referrer-Policy: التحكم بمعلومات المُحيل (Referer)
 * - Content-Security-Policy: تقييد مصادر المحتوى المسموح بها
 */
class SecurityHeadersMiddleware
{
    /**
     * معالجة الطلب وإضافة الرؤوس الأمنية للاستجابة.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // منع تضمين الصفحة في إطار iframe (حماية من هجمات Clickjacking)
        $response->headers->set('X-Frame-Options', 'DENY');

        // تفعيل حماية XSS المدمجة في المتصفح
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // منع المتصفح من تخمين نوع الملف (يجب احترام Content-Type)
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // التحكم بمعلومات المُحيل المرسلة مع الطلبات الخارجية
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // سياسة أمان المحتوى - تقييد مصادر الأكواد والأنماط والصور
        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:;");

        return $response;
    }
}
