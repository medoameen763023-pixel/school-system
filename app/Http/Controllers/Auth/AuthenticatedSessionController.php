<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * متحكم جلسات المصادقة - AuthenticatedSessionController
 * 
 * مسؤول عن إظهار شاشة تسجيل الدخول ومعالجة طلبات الدخول والخروج من النظام (Login/Logout).
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * معالجة طلب تسجيل الدخول.
     *
     * بعد التحقق من البريد وكلمة المرور بنجاح:
     * 1. إذا كان 2FA مُفعّل → يُعاد التوجيه لصفحة إدخال الكود
     * 2. إذا كان 2FA إلزامي ولم يُعده → يُعاد التوجيه لصفحة الإعداد
     * 3. خلاف ذلك → يدخل مباشرة للوحة التحكم
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // التحقق من حالة المصادقة الثنائية بعد تسجيل الدخول الناجح
        if ($user->hasTwoFactorEnabled()) {
            // 2FA مُفعّل → توجيه لصفحة إدخال الكود
            return redirect()->route('two-factor.verify');
        }

        if ($user->mustUseTwoFactor() && !$user->hasTwoFactorEnabled()) {
            // 2FA إلزامي (admin) ولم يُعده بعد → توجيه لصفحة الإعداد
            return redirect()->route('two-factor.setup');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
