<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

/**
 * متحكم إدارة المعلمين - TeacherController
 * 
 * يتعامل مع عمليات CRUD للمعلمين (عرض، إضافة، تعديل، حذف).
 * عند إضافة/تعديل معلم يتم إنشاء/تحديث حساب المستخدم المرتبط أيضاً.
 * يدعم ربط المعلم بالمواد التي يدرّسها.
 */
class TeacherController extends Controller
{
    /**
     * عرض قائمة المعلمين مع ترقيم الصفحات (15 لكل صفحة).
     */
    public function index()
    {
        $teachers = Teacher::with('user')->orderBy('full_name_ar')->paginate(15);
        return view('admin.teachers.index', compact('teachers'));
    }

    /**
     * عرض نموذج إضافة معلم جديد مع قائمة المواد المتاحة.
     */
    public function create()
    {
        $subjects = Subject::orderBy('name_ar')->get();
        return view('admin.teachers.create', compact('subjects'));
    }

    /**
     * حفظ معلم جديد في قاعدة البيانات.
     * 
     * يعمل داخل Transaction:
     * 1. إنشاء حساب مستخدم بدور "teacher"
     * 2. إنشاء سجل المعلم مع رقم وظيفي تلقائي
     * 3. ربط المعلم بالمواد المحددة عبر sync()
     */
    public function store(StoreTeacherRequest $request)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // إنشاء حساب المستخدم لتسجيل الدخول
            $user = User::create([
                'name' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'teacher',
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'status' => 'active',
            ]);

            // إنشاء بيانات المعلم المهنية
            $teacher = Teacher::create([
                'user_id' => $user->id,
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'phone' => $validated['phone'],
                'specialization' => $validated['specialization'] ?? null,
                'hire_date' => $validated['hire_date'] ?? now(),
                'status' => 'active',
                'employee_id' => 'T' . time(), // رقم وظيفي تلقائي
            ]);

            // ربط المعلم بالمواد المحددة (إن وُجدت)
            if (!empty($validated['subjects'])) {
                $teacher->subjects()->sync($validated['subjects']);
            }

            DB::commit();

            return redirect()->route('admin.teachers.index')->with('success', __('Teacher added successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error adding teacher: ' . $e->getMessage()))->withInput();
        }
    }

    /**
     * عرض نموذج تعديل بيانات معلم مع المواد المختارة مسبقاً.
     */
    public function edit(Teacher $teacher)
    {
        $subjects = Subject::orderBy('name_ar')->get();
        $teacherSubjects = $teacher->subjects->pluck('id')->toArray(); // المواد المختارة حالياً
        return view('admin.teachers.edit', compact('teacher', 'subjects', 'teacherSubjects'));
    }

    /**
     * تحديث بيانات معلم في قاعدة البيانات.
     * يحدّث حساب المستخدم وبيانات المعلم والمواد المرتبطة.
     */
    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // تحديث حساب المستخدم
            $user = $teacher->user;
            if ($user) {
                $user->update([
                    'name' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                    'email' => $validated['email'],
                    'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                    'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                ]);

                // تحديث كلمة المرور فقط إذا تم إدخال واحدة جديدة
                if (!empty($validated['password'])) {
                    $user->update(['password' => Hash::make($validated['password'])]);
                }
            }

            // تحديث بيانات المعلم
            $teacher->update([
                'full_name_ar' => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'full_name_en' => $validated['first_name_en'] . ' ' . $validated['last_name_en'],
                'phone' => $validated['phone'],
                'specialization' => $validated['specialization'] ?? null,
            ]);

            // تحديث المواد المرتبطة (sync يحذف القديمة ويضيف الجديدة)
            if (isset($validated['subjects'])) {
                $teacher->subjects()->sync($validated['subjects']);
            }

            DB::commit();

            return redirect()->route('admin.teachers.index')->with('success', __('Teacher updated successfully.'));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error updating teacher: ' . $e->getMessage()))->withInput();
        }
    }

    /**
     * حذف معلم وحساب المستخدم المرتبط به.
     */
    public function destroy(Teacher $teacher)
    {
        try {
            DB::beginTransaction();
            $user = $teacher->user;
            $teacher->delete();
            if ($user) $user->delete();
            DB::commit();
            return redirect()->back()->with('success', __('Teacher deleted successfully.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Error deleting teacher.'));
        }
    }
}
