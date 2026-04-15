<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * متحكم روابط استعادة كلمة المرور - PasswordResetLinkController
 * 
 * يتعامل مع طلبات المستخدمين لاستعادة كلمة المرور المنسية ويرسل رابط الاستعادة لبريدهم.
 */
class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // سنرسل رابط إعادة ضبط كلمة المرور لهذا المستخدم. بمجرد محاولة
        // إرسال الرابط، سنفحص الاستجابة ثم نرى الرسالة التي
        // نحتاج لعرضها للمستخدم. وأخيراً، سنرسل استجابة مناسبة.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
