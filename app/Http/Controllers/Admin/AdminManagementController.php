<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * متحكم إدارة مدراء النظام (فرعيين/رئيسيين) - AdminManagementController
 * 
 * يتيح للمدير الرئيسي (Super Admin) إنشاء حسابات لمدراء فرعيين وتحديد صلاحياتهم مستقبلاً،
 * مع حماية حساب المدير الرئيسي من التعديل أو الحذف من قبل المدراء الآخرين.
 */
class AdminManagementController extends Controller
{
    /**
     * عرض قائمة جميع المدراء في النظام.
     * (المدير الرئيسي يظهر أولاً)
     */
    public function index()
    {
        $admins = User::where('role', 'admin')->orderByDesc('is_super_admin')->orderBy('name')->paginate(20);
        return view('admin.admins.index', compact('admins'));
    }

    /**
     * عرض نموذج إنشاء حساب مدير فرعي جديد.
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * حفظ بيانات المدير الفرعي الجديد في النظام وتشفير كلمة المرور.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        User::create([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'password'       => Hash::make($validated['password']),
            'phone'          => $validated['phone'] ?? null,
            'role'           => 'admin',
            'is_super_admin' => false, // دائماً مسؤول فرعي
            'status'         => 'active',
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'تم إضافة المدير الفرعي بنجاح');
    }

    /**
     * عرض نموذج تعديل بيانات مدير مسجل.
     */
    public function edit(User $admin)
    {
        // منع تعديل حساب المدير الرئيسي إذا لم يكن المستخدم الحالي هو نفسه المدير الرئيسي
        if ($admin->is_super_admin && $admin->id !== auth()->id()) {
            return back()->with('error', 'لا يمكن تعديل المدير الرئيسي');
        }

        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * تحديث بيانات حساب المدير الفرعي.
     */
    public function update(Request $request, User $admin)
    {
        // حماية أمنية: منع المدراء الفرعيين من المساس بحساب المدير الرئيسي
        if ($admin->is_super_admin && !auth()->user()->is_super_admin) {
            return back()->with('error', 'لا يمكن تعديل المدير الرئيسي');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $admin->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $admin->update(['password' => Hash::make($validated['password'])]);
        }

        return redirect()->route('admin.admins.index')->with('success', 'تم تحديث بيانات المدير بنجاح');
    }

    /**
     * حذف حساب المدير الفرعي.
     * عمليات الحذف مقيدة بحيث لا تمس المدير الرئيسي (Super Admin) ولا تسمح لمن يسجل الدخول بحذف نفسه.
     */
    public function destroy(User $admin)
    {
        // منع حذف المدير الرئيسي
        if ($admin->is_super_admin) {
            return back()->with('error', 'لا يمكن حذف المدير الرئيسي');
        }

        // منع المستخدم من حذف حسابه الشخصي أثناء استخدامه
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'لا يمكنك حذف حسابك');
        }

        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', 'تم حذف المدير الفرعي');
    }
}
