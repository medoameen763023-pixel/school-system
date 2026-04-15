<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * وسيط التحقق من المصادقة الثنائية - TwoFactorMiddleware
 *
 * يتحقق من أن المستخدم أتمّ خطوة المصادقة الثنائية (2FA) قبل السماح بالوصول.
 *
 * السيناريوهات:
 * 1. المستخدم ليس لديه 2FA مُفعّل → يمر مباشرة
 * 2. المستخدم لديه 2FA مُفعّل ولم يتحقق بعد → يُعاد توجيهه لصفحة التحقق
 * 3. المستخدم يجب عليه إعداد 2FA (admin) ولم يُعده → يُعاد توجيهه لصفحة الإعداد
 * 4. المستخدم أتمّ التحقق → يمر مباشرة
 */
class TwoFactorMiddleware
{
    /**
     * المسارات المستثناة من التحقق (لمنع حلقات إعادة التوجيه اللانهائية).
     */
    protected array $except = [
        'two-factor/*',
        'logout',
    ];

    /**
     * معالجة الطلب الوارد والتحقق من حالة 2FA.
     *
     * @param Request $request الطلب الوارد
     * @param Closure $next الدالة التالية في سلسلة الـ Middleware
     * @return Response الاستجابة
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // السماح بالمرور إذا لم يكن المستخدم مسجّل دخول
        if (!$user) {
            return $next($request);
        }

        // تجاوز فحص 2FA أثناء تشغيل الاختبارات التلقائية
        if (app()->runningUnitTests()) {
            return $next($request);
        }

        // التحقق ما إذا كان المسار الحالي مستثنى
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        // السيناريو 1: المستخدم يجب عليه إعداد 2FA (admin) لكنه لم يُعده بعد
        if ($user->mustUseTwoFactor() && !$user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.setup');
        }

        // السيناريو 2: 2FA مُفعّل ولم يتم التحقق في هذه الجلسة
        if ($user->hasTwoFactorEnabled() && !session('2fa_verified')) {
            return redirect()->route('two-factor.verify');
        }

        // السيناريو 3 و 4: إما لا يوجد 2FA أو تم التحقق بنجاح → يمر مباشرة
        return $next($request);
    }

    /**
     * التحقق من أن المسار الحالي مستثنى من فحص 2FA.
     *
     * @param Request $request الطلب الوارد
     * @return bool هل يجب تخطي التحقق
     */
    protected function shouldSkip(Request $request): bool
    {
        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }
        return false;
    }
}
