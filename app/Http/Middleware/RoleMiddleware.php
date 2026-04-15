<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * طبقة حماية التحقق من الدور - RoleMiddleware
 * 
 * تتحقق من دور المستخدم المسجّل قبل السماح بالوصول للصفحة.
 * تُستخدم في المسارات لتقييد الوصول حسب الدور (admin, teacher, student, parent).
 * 
 * مثال الاستخدام في المسارات:
 * Route::middleware('check_role:admin')->group(function() { ... });
 * Route::middleware('check_role:admin,teacher')->group(function() { ... });
 */
class RoleMiddleware
{
    /**
     * معالجة الطلب الوارد والتحقق من الدور.
     * 
     * @param Request $request الطلب الوارد
     * @param Closure $next الدالة التالية في سلسلة الـ Middleware
     * @param string ...$roles الأدوار المسموح بها (يمكن تمرير عدة أدوار)
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        // التحقق من أن المستخدم مسجّل دخول
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // التحقق من أن دور المستخدم ضمن الأدوار المسموحة
        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
