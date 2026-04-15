<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * طلب نموذج (FormRequest) - تسجيل الدخول
 *
 * يعالج التحقق من صحة بيانات تسجيل الدخول المدخلة من قبل المستخدم.
 * يتضمن:
 * - حماية ضد محاولات الدخول المتكررة (Rate Limiting)
 * - قفل الحساب مؤقتاً بعد 5 محاولات فاشلة (15 دقيقة)
 * - إرسال إشعار بريدي عند قفل الحساب
 */
class LoginRequest extends FormRequest
{
    /**
     * تحديد ما إذا كان المستخدم مخولاً بإرسال هذا الطلب.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قواعد التحقق من صحة البيانات المدخلة.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * محاولة مصادقة بيانات الدخول.
     *
     * الخطوات:
     * 1. التحقق من Rate Limiting (حماية من الطلبات المتكررة)
     * 2. التحقق من قفل الحساب (هل تجاوز محاولات الفشل)
     * 3. محاولة المصادقة بالبريد/اسم المستخدم + كلمة المرور
     * 4. عند الفشل: زيادة عداد المحاولات (وقفل بعد 5 فشل)
     * 5. عند النجاح: إعادة تعيين العداد
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        // الخطوة 1: التحقق من Rate Limiting
        $this->ensureIsNotRateLimited();

        $login = $this->input('login');

        // تحديد ما إذا كان المدخل بريد إلكتروني أو اسم مستخدم
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // الخطوة 2: البحث عن المستخدم والتحقق من القفل
        $user = User::where($field, $login)->first();

        if ($user && $user->isLocked()) {
            // الحساب مقفل — عرض رسالة مع الوقت المتبقي
            $minutes = now()->diffInMinutes($user->locked_until, false);
            $minutes = max(1, (int) ceil($minutes));

            throw ValidationException::withMessages([
                'login' => __('Your account is locked. Please try again after :minutes minutes.', [
                    'minutes' => $minutes,
                ]),
            ]);
        }

        // الخطوة 3: محاولة المصادقة
        if (! Auth::attempt([$field => $login, 'password' => $this->input('password')], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // الخطوة 4: زيادة عداد المحاولات الفاشلة للمستخدم
            if ($user) {
                $locked = $user->incrementFailedAttempts($this->ip());

                if ($locked) {
                    // تم قفل الحساب — عرض رسالة مخصصة
                    throw ValidationException::withMessages([
                        'login' => __('Your account has been locked for :minutes minutes due to too many failed attempts.', [
                            'minutes' => User::LOCKOUT_DURATION,
                        ]),
                    ]);
                }
            }

            throw ValidationException::withMessages([
                'login' => trans('auth.failed'),
            ]);
        }

        // الخطوة 5: نجاح المصادقة — إعادة تعيين العداد
        if ($user) {
            $user->resetFailedAttempts();
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * التأكد من أن الطلب ليس محدود السرعة (Rate Limited).
     * يسمح بـ 5 محاولات قبل تفعيل الحماية.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * الحصول على مفتاح Rate Limiting الفريد للطلب.
     * يعتمد على اسم المستخدم + عنوان IP.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('login')).'|'.$this->ip());
    }
}
