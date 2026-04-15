<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * متحكم سجل نشاطات النظام - ActivityLogController
 *
 * يتيح للإدارة العليا الاطلاع على سجل حركات وتفاعلات المستخدمين داخل النظام
 * (مثل محاولات الدخول، التعديلات الحساسة، الأخطاء).
 *
 * يتضمن أيضاً:
 * - عرض الحسابات المقفلة
 * - فك قفل الحسابات يدوياً
 * - سجل التدقيق الشامل (عبر spatie/laravel-activitylog)
 */
class ActivityLogController extends Controller
{
    /**
     * عرض قائمة سجل النشاطات (Log).
     * يدمج سجلات النظام المخصصة مع سجلات spatie/laravel-activitylog.
     * مع إمكانية البحث والفلترة حسب نوع الحدث/الإجراء (Action).
     */
    public function index(Request $request)
    {
        // سجلات النظام المخصصة (الموجودة من قبل)
        $query = ActivityLog::with('user');

        // فلترة حسب الإجراء
        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(30);

        // سجلات spatie (إذا كانت الحزمة مثبتة)
        $spatieActivities = collect();
        if (class_exists(\Spatie\Activitylog\Models\Activity::class)) {
            $spatieQuery = \Spatie\Activitylog\Models\Activity::with('causer')
                ->orderBy('created_at', 'desc');

            // فلترة حسب النوع
            if ($request->filled('action')) {
                $spatieQuery->where('description', 'like', '%' . $request->action . '%');
            }

            $spatieActivities = $spatieQuery->limit(50)->get();
        }

        return view('admin.logs.index', compact('logs', 'spatieActivities'));
    }

    /**
     * عرض قائمة الحسابات المقفلة.
     * يعرض جميع الحسابات التي تم قفلها بسبب محاولات دخول فاشلة متكررة.
     */
    public function lockedAccounts()
    {
        // جلب الحسابات المقفلة (locked_until في المستقبل أو لديها محاولات فاشلة >= 5)
        $lockedUsers = User::where(function ($query) {
            $query->where('locked_until', '>', now())
                  ->orWhere('failed_login_attempts', '>=', User::MAX_LOGIN_ATTEMPTS);
        })
        ->withoutGlobalScopes()
        ->orderBy('locked_until', 'desc')
        ->get();

        return view('admin.logs.locked-accounts', compact('lockedUsers'));
    }

    /**
     * فك قفل حساب مستخدم يدوياً.
     * يُعيد تعيين عداد المحاولات الفاشلة وتاريخ القفل.
     *
     * @param User $user المستخدم المراد فك قفل حسابه
     */
    public function unlockAccount(User $user)
    {
        $user->unlock();

        // تسجيل عملية فك القفل في سجل النشاطات
        ActivityLog::log(
            'فك قفل حساب يدوياً',
            'User',
            $user->id,
            'تم فك القفل بواسطة: ' . auth()->user()->name
        );

        return redirect()->route('admin.locked-accounts')
            ->with('success', __('Account unlocked successfully for: :name', ['name' => $user->name]));
    }

    /**
     * محو جميع السجلات — فقط للمدير الرئيسي (Super Admin).
     * يحذف جميع سجلات النشاطات المخصصة وسجلات spatie التلقائية.
     */
    public function clearLogs()
    {
        // التحقق من أن المستخدم مدير رئيسي
        abort_unless(auth()->user()->is_super_admin, 403, 'غير مصرح لك بهذا الإجراء');

        // حذف سجلات النشاطات المخصصة
        ActivityLog::truncate();

        // حذف سجلات spatie التلقائية
        if (class_exists(\Spatie\Activitylog\Models\Activity::class)) {
            \Spatie\Activitylog\Models\Activity::truncate();
        }

        return redirect()->route('admin.logs.index')
            ->with('success', __('All logs have been cleared successfully'));
    }
}
