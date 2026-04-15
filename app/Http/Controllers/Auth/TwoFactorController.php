<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

/**
 * متحكم المصادقة الثنائية - TwoFactorController
 *
 * يتولى إدارة نظام التحقق بخطوتين (2FA) باستخدام Google Authenticator.
 * يشمل: إعداد 2FA، تفعيله، تعطيله، التحقق بالكود، واستخدام أكواد الاسترداد.
 *
 * 2FA إلزامي للمسؤولين (admin) واختياري للمعلمين (teacher).
 */
class TwoFactorController extends Controller
{
    /**
     * كائن Google2FA لتوليد الأكواد والتحقق منها.
     */
    protected Google2FA $google2fa;

    /**
     * تهيئة المتحكم وإنشاء كائن Google2FA.
     */
    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * عرض صفحة إعداد المصادقة الثنائية مع QR Code.
     *
     * يقوم بتوليد مفتاح سري جديد وعرضه كـ QR Code لمسحه بتطبيق Google Authenticator.
     * إذا كان المستخدم فعّل 2FA مسبقاً، يُعاد توجيهه للملف الشخصي.
     */
    public function setup(Request $request)
    {
        $user = Auth::user();

        // إذا كان 2FA مُفعّل بالفعل، العودة للملف الشخصي
        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('profile.edit')
                ->with('info', __('Two-factor authentication is already enabled.'));
        }

        // توليد مفتاح سري جديد أو استخدام المحفوظ في الجلسة
        $secret = $request->session()->get('2fa_setup_secret');
        if (!$secret) {
            $secret = $this->google2fa->generateSecretKey();
            $request->session()->put('2fa_setup_secret', $secret);
        }

        // توليد رابط QR Code لتطبيق المصادقة
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),       // اسم التطبيق
            $user->email,             // البريد الإلكتروني للمستخدم
            $secret                   // المفتاح السري
        );

        return view('auth.two-factor-setup', [
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    /**
     * تفعيل المصادقة الثنائية بعد التحقق من الكود.
     *
     * يتحقق من أن الكود المُدخل صحيح ثم يحفظ المفتاح السري
     * ويُنشئ أكواد استرداد احتياطية ويُفعّل 2FA.
     */
    public function enable(Request $request)
    {
        // التحقق من صحة المدخلات
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => __('Please enter the verification code.'),
            'code.size' => __('The verification code must be 6 digits.'),
        ]);

        $user = Auth::user();
        $secret = $request->session()->get('2fa_setup_secret');

        // التأكد من وجود المفتاح السري في الجلسة
        if (!$secret) {
            return redirect()->route('two-factor.setup')
                ->with('error', __('Session expired. Please try again.'));
        }

        // التحقق من صحة الكود المُدخل مع المفتاح السري
        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors([
                'code' => __('Invalid verification code. Please try again.'),
            ]);
        }

        // توليد أكواد الاسترداد الاحتياطية
        $recoveryCodes = $user->generateRecoveryCodes();

        // حفظ بيانات 2FA في قاعدة البيانات
        $user->forceFill([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_enabled' => true,
            'two_factor_confirmed_at' => now(),
        ])->save();

        // مسح المفتاح المؤقت من الجلسة
        $request->session()->forget('2fa_setup_secret');

        // تعيين حالة التحقق في الجلسة الحالية (لا يُطلب الكود مرة أخرى)
        $request->session()->put('2fa_verified', true);

        return view('auth.two-factor-recovery-codes', [
            'recoveryCodes' => $recoveryCodes,
        ]);
    }

    /**
     * إلغاء تفعيل المصادقة الثنائية.
     *
     * يتطلب إدخال كلمة المرور الحالية للتأكيد.
     * لا يمكن للمسؤولين (admin) إلغاء 2FA لأنه إلزامي لهم.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = Auth::user();

        // منع المسؤولين من إلغاء 2FA (إلزامي لهم)
        if ($user->mustUseTwoFactor()) {
            return back()->with('error', __('Two-factor authentication is mandatory for administrators.'));
        }

        // التحقق من كلمة المرور
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => __('The password is incorrect.'),
            ]);
        }

        // إلغاء جميع بيانات 2FA
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_enabled' => false,
            'two_factor_confirmed_at' => null,
        ])->save();

        // مسح حالة التحقق من الجلسة
        $request->session()->forget('2fa_verified');

        return redirect()->route('profile.edit')
            ->with('success', __('Two-factor authentication has been disabled.'));
    }

    /**
     * عرض صفحة إدخال كود التحقق بعد تسجيل الدخول.
     *
     * تظهر هذه الصفحة فقط بعد إدخال البريد وكلمة المرور بنجاح،
     * عندما يكون 2FA مُفعّلاً للمستخدم.
     */
    public function showVerify()
    {
        // إذا لم يكن المستخدم قد سجل الدخول أو لا يملك 2FA
        if (!Auth::check() || !Auth::user()->hasTwoFactorEnabled()) {
            return redirect()->route('dashboard');
        }

        // إذا تم التحقق بالفعل في هذه الجلسة
        if (session('2fa_verified')) {
            return redirect()->route('dashboard');
        }

        return view('auth.two-factor-verify');
    }

    /**
     * التحقق من كود المصادقة الثنائية المُدخل.
     *
     * يتحقق من صحة الكود المكون من 6 أرقام من تطبيق Google Authenticator.
     * عند النجاح، يُسجل حالة التحقق في الجلسة ويُعيد التوجيه للوحة التحكم.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => __('Please enter the verification code.'),
            'code.size' => __('The verification code must be 6 digits.'),
        ]);

        $user = Auth::user();

        // فك تشفير المفتاح السري المحفوظ
        $secret = decrypt($user->two_factor_secret);

        // التحقق من صحة الكود
        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors([
                'code' => __('Invalid verification code. Please try again.'),
            ]);
        }

        // تسجيل نجاح التحقق في الجلسة
        $request->session()->put('2fa_verified', true);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * التحقق باستخدام كود استرداد احتياطي.
     *
     * كل كود استرداد يُستخدم مرة واحدة فقط.
     * بعد الاستخدام، يتم حذفه من القائمة.
     */
    public function verifyRecovery(Request $request)
    {
        $request->validate([
            'recovery_code' => ['required', 'string'],
        ], [
            'recovery_code.required' => __('Please enter a recovery code.'),
        ]);

        $user = Auth::user();

        // جلب أكواد الاسترداد المحفوظة وفك تشفيرها
        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

        // البحث عن الكود المُدخل في القائمة
        $code = $request->recovery_code;
        $key = array_search($code, $recoveryCodes);

        if ($key === false) {
            return back()->withErrors([
                'recovery_code' => __('Invalid recovery code.'),
            ]);
        }

        // حذف الكود المُستخدم من القائمة (كل كود يُستخدم مرة واحدة)
        unset($recoveryCodes[$key]);
        $recoveryCodes = array_values($recoveryCodes);

        // تحديث أكواد الاسترداد في قاعدة البيانات
        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ])->save();

        // تسجيل نجاح التحقق في الجلسة
        $request->session()->put('2fa_verified', true);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * إعادة توليد أكواد الاسترداد الاحتياطية.
     *
     * يتطلب إدخال كلمة المرور الحالية للتأكيد.
     * يُلغي جميع الأكواد القديمة ويُنشئ مجموعة جديدة.
     */
    public function regenerateCodes(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = Auth::user();

        // التحقق من كلمة المرور
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => __('The password is incorrect.'),
            ]);
        }

        // توليد أكواد جديدة
        $recoveryCodes = $user->generateRecoveryCodes();

        // حفظ الأكواد الجديدة المشفرة
        $user->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ])->save();

        return view('auth.two-factor-recovery-codes', [
            'recoveryCodes' => $recoveryCodes,
        ]);
    }
}
