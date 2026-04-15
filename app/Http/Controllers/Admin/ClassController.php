<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassRequest;
use App\Models\SchoolClass;

/**
 * متحكم إدارة الصفوف الدراسية - ClassController
 * 
 * يتعامل مع عمليات CRUD للصفوف (عرض، إضافة، تعديل، حذف).
 * لا يسمح بحذف صف يحتوي على شُعب أو طلاب مسجلين.
 */
class ClassController extends Controller
{
    /**
     * عرض جميع الصفوف مع عدد الشُعب والطلاب في كل صف.
     * يتم الترتيب حسب المستوى الدراسي ثم الاسم.
     */
    public function index()
    {
        $classes = SchoolClass::with(['sections.classTeacher'])
            ->withCount('sections', 'students') // إضافة عمودي العدد
            ->orderBy('grade_level')
            ->orderBy('name_ar')
            ->get();
            
        $teachers = \App\Models\Teacher::all();
            
        return view('admin.classes.index', compact('classes', 'teachers'));
    }

    /**
     * إنشاء وحفظ صف دراسي جديد في قاعدة البيانات.
     */
    public function store(StoreClassRequest $request)
    {
        SchoolClass::create($request->validated());

        return redirect()->back()->with('success', __('Class created successfully.'));
    }

    /**
     * تحديث بيانات صف دراسي (مثل تغيير اسم الصف أو مساره).
     */
    public function update(StoreClassRequest $request, $id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->update($request->validated());

        return redirect()->back()->with('success', __('Class updated successfully.'));
    }

    /**
     * حذف صف دراسي.
     * يمنع الحذف إذا كان الصف يحتوي على شُعب أو طلاب (حماية التكامل المرجعي).
     */
    public function destroy($id)
    {
        $class = SchoolClass::findOrFail($id);
        
        // التحقق من عدم وجود شُعب أو طلاب مرتبطين
        if ($class->sections()->count() > 0 || $class->students()->count() > 0) {
            return redirect()->back()->with('error', __('Cannot delete class with associated sections or students.'));
        }

        $class->delete();

        return redirect()->back()->with('success', __('Class deleted successfully.'));
    }
}
