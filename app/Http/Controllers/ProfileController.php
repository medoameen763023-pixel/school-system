<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * متحكم إدارة الصفحة الشخصية للمستخدم - ProfileController
 * 
 * يتيح لأي مستخدم مسجل الدخول (مدير، معلم، طالب، ولي أمر) تعديل بياناته
 * الشخصية (الاسم، البريد) أو حذف حسابه النهائي.
 */
class ProfileController extends Controller
{
    /**
     * عرض شاشة الملف الشخصي للمستخدم الحالي.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * تحديث بيانات الملف الشخصي المدخلة من قبل المستخدم.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        // إعادة ضبط حالة التحقق من البريد الإلكتروني في حال تغييره
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * حذف حساب المستخدم نهائياً وتسجيل خروجه.
     * يتطلب تأكيد كلمة المرور الحالية قبل الحذف.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
