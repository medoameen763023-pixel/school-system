<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * متحكم تعيين كلمة مرور جديدة - NewPasswordController
 * 
 * يختص بشاشة وإجراءات إعداد كلمة مرور جديدة بعد استخدام رابط استعادة كلمة المرور (Reset Password).
 */
class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // هنا سنحاول إعادة ضبط كلمة مرور المستخدم. إذا نجحت العملية
        // سنقوم بتحديث كلمة المرور في نموذج مستخدم فعلي وحفظها في
        // قاعدة البيانات. وإلا سنقوم بتحليل الخطأ وإرجاع الاستجابة.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // إذا تمت إعادة ضبط كلمة المرور بنجاح، سنقوم بإعادة توجيه المستخدم إلى
        // واجهة التطبيق الرئيسية المصادق عليها. إذا كان هناك خطأ يمكننا
        // إعادته إلى حيث أتى مع رسالة الخطأ الخاصة به.
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
