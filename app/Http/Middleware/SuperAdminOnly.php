<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * طبقة حماية المدير الأعلى فقط - SuperAdminOnly
 * 
 * تقيّد الوصول للمسارات الحساسة بحيث يمكن فقط للمدير الأعلى (Super Admin) الدخول.
 * المديرون الفرعيون (Sub-Admins) لا يمكنهم الوصول للمسارات المحمية بهذا الـ Middleware.
 * 
 * تُستخدم لحماية صفحات مثل:
 * - إدارة حسابات المديرين
 * - النسخ الاحتياطي
 * - الصلاحيات
 * - الإعدادات الحساسة
 */
class SuperAdminOnly
{
    /**
     * التحقق من أن المستخدم هو المدير الأعلى.
     * يجب أن يكون: مسجل دخول + دوره admin + حقل is_super_admin = true.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin' || !auth()->user()->is_super_admin) {
            abort(403, 'هذا الإجراء مخصص للمدير الرئيسي فقط.');
        }

        return $next($request);
    }
}
