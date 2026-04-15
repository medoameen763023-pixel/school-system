<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * متحكم إدارة أولياء الأمور - ParentController
 * 
 * يتعامل مع حسابات أولياء الأمور وربطهم بناءائهم (الطلاب).
 * جميع عمليات الإضافة والحذف تتم على جدول users بدور 'parent'.
 */
class ParentController extends Controller
{
    /**
     * عرض قائمة أولياء الأمور مع أبنائهم المرتبطين بهم.
     */
    public function index()
    {
        // جلب المستخدمين الذين دورهم 'parent' مع الأبناء المرتبطين
        $parents = User::where('role', 'parent')->with('children')->orderBy('name')->paginate(15);
        return view('admin.parents.index', compact('parents'));
    }

    /**
     * عرض نموذج إضافة ولي أمر جديد مع قائمة الطلاب لاختيار الأبناء.
     */
    public function create()
    {
        // جلب جميع الطلاب لربطهم بولي الأمر الجديد
        $students = Student::orderBy('full_name_ar')->get(); 
        return view('admin.parents.create', compact('students'));
    }

    /**
     * حفظ حساب ولي أمر جديد وربطه بالأبناء المحددين.
     * يستخدم Transaction لضمان إنشاء الحساب وربط الأبناء بنجاح.
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
            'phone' => 'required|string|max:20',
            'student_ids' => 'nullable|array',         // مصفوفة بمعرّفات الأبناء المختارين
            'student_ids.*' => 'exists:students,id',
        ]);

        try {
            DB::beginTransaction();

            // إنشاء حساب ولي الأمر
            $user = User::create([
                'name' => $request->full_name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'role' => 'parent',
                'full_name_ar' => $request->full_name,
                'full_name_en' => $request->full_name,
                'status' => 'active',
            ]);

            // ربط ولي الأمر بالأبناء المحددين (جدول parent_student Pivot)
            if ($request->has('student_ids')) {
                 $user->children()->sync($request->student_ids);
            }

            DB::commit();

            return redirect()->route('admin.parents.index')->with('success', __('Parent added successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error adding parent: ' . $e->getMessage()))->withInput();
        }
    }

    /**
     * عرض نموذج تعديل بيانات ولي أمر وتغيير الأبناء المرتبطين.
     */
    public function edit(User $parent)
    {
        $students = Student::orderBy('full_name_ar')->get();
        // جلب معرّفات الأبناء المرتبطين مسبقاً لعرضها في نموذج التعديل
        $linkedStudentIds = $parent->children->pluck('id')->toArray();
        return view('admin.parents.edit', compact('parent', 'students', 'linkedStudentIds'));
    }

    /**
     * تحديث بيانات ولي أمر وتحديث الأبناء المرتبطين.
     */
    public function update(Request $request, User $parent)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $parent->id,
            'password' => 'nullable|string|min:6', // اختياري عند التعديل
            'phone' => 'required|string|max:20',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        try {
            DB::beginTransaction();

            // تحديث الحساب
            $parent->update([
                'name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'full_name_ar' => $request->full_name,
                'full_name_en' => $request->full_name,
            ]);

            // تحديث كلمة المرور فقط إذا تم إدخال واحدة جديدة
            if ($request->filled('password')) {
                $parent->update(['password' => Hash::make($request->password)]);
            }

            // تحديث الربط مع الأبناء (يحذف القديم ويضيف الجديد)
            $parent->children()->sync($request->student_ids ?? []);

            DB::commit();

            return redirect()->route('admin.parents.index')->with('success', __('Parent updated successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error updating parent: ') . $e->getMessage())->withInput();
        }
    }

    /**
     * حذف حساب ولي أمر.
     */
    public function destroy(User $parent)
    {
        try {
            DB::beginTransaction();
            $parent->delete();
            DB::commit();
            return redirect()->back()->with('success', __('Parent deleted successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error deleting parent.'));
        }
    }
}
