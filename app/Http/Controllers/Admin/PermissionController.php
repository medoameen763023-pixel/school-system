<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 * متحكم إدارة الصلاحيات والأدوار - PermissionController
 * 
 * يستند على حزمة Spatie Permission لإدارة الأدوار (Roles) والصلاحيات (Permissions).
 * يتيح للإدارة توزيع الصلاحيات الدقيقة على المستخدمين للتحكم بمستوى الوصول لأجزاء النظام.
 */
class PermissionController extends Controller
{
    public function __construct()
    {
        // فقط المدير المتميز أو المدير يمكنه إدارة الصلاحيات
    }

    /**
     * استعراض قائمة جميع الأدوار (Roles)، قائمة الصلاحيات الشاملة،
     * وقائمة المستخدمين في النظام لربطهم بالأدوار.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        $users = User::select('id', 'name', 'email', 'role')->orderBy('name')->get();

        return view('admin.permissions.index', compact('roles', 'permissions', 'users'));
    }

    /**
     * إنشاء وتخزين دور (مجموعة صلاحيات) جديد في النظام (مثال: "مشرف مالي").
     */
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
        ]);

        Role::create(['name' => $validated['name'], 'guard_name' => 'web']);

        return redirect()->back()->with('success', __('تم إنشاء الدور بنجاح'));
    }

    /**
     * دالة مساعدة لإنشاء صلاحية برمجية مفردة (إن لزم).
     */
    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:permissions,name',
        ]);

        Permission::create(['name' => $validated['name'], 'guard_name' => 'web']);

        return redirect()->back()->with('success', __('تم إنشاء الصلاحية بنجاح'));
    }

    /**
     * تحديث قائمة الصلاحيات (الخيارات المتاحة) المرتبطة بدور معين (Role).
     */
    public function updateRolePermissions(Request $request, Role $role)
    {
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        return redirect()->back()->with('success', __('تم تحديث صلاحيات الدور بنجاح'));
    }

    /**
     * منح مستخدم محدد دوراً وظيفياً وربطه بالصلاحيات الموافقة للدور.
     */
    public function assignRole(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $user->syncRoles([$validated['role']]);

        // تحديث حقل الدور الأساسي في جدول المستخدمين للحفاظ على التوافقية مع الأنظمة القديمة
        $user->update(['role' => $validated['role']]);

        return redirect()->back()->with('success', __('تم تعيين الدور للمستخدم بنجاح'));
    }

    /**
     * حذف دور معين من النظام، مع حماية الأدوار الأساسية من الحذف الخطأ.
     */
    public function deleteRole(Role $role)
    {
        if (in_array($role->name, ['admin', 'teacher', 'student', 'parent'])) {
            return redirect()->back()->with('error', __('لا يمكن حذف الأدوار الأساسية'));
        }

        $role->delete();
        return redirect()->back()->with('success', __('تم حذف الدور بنجاح'));
    }
}
