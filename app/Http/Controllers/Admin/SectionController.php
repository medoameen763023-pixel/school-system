<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

/**
 * متحكم إدارة الشُعب الدراسية - SectionController
 * 
 * يتعامل مع عمليات الإضافة والحذف للشعب المرتبطة بالصفوف (مثل: شعبة أ، شعبة ب).
 */
class SectionController extends Controller
{
    /**
     * إنشاء شعبة دراسية جديدة مرتبطة بصف.
     */
    public function store(Request $request)
    {
        $request->validate([
            'section_name' => 'required|string|max:10', // اسم الشعبة (مثل: A أو أ)
            'class_id' => 'required|exists:classes,id', // معرّف الصف المرتبط
            'capacity' => 'nullable|integer|min:1',     // السعة القصوى للطلاب (اختياري)
            'class_teacher_id' => 'nullable|exists:teachers,id', // مربي الفصل (اختياري)
        ]);

        Section::create($request->only(['class_id', 'section_name', 'capacity', 'class_teacher_id']));

        return redirect()->back()->with('success', __('Section created successfully.'));
    }

    /**
     * حذف شعبة دراسية.
     * يمنع الحذف إذا كان هناك طلاب مسجلين في هذه الشعبة.
     */
    public function destroy($id)
    {
        $section = Section::findOrFail($id);
        
        // التحقق من عدم وجود طلاب مرتبطين قبل الحذف
        if ($section->students()->count() > 0) {
            return redirect()->back()->with('error', __('Cannot delete section with associated students.'));
        }

        $section->delete();

        return redirect()->back()->with('success', __('Section deleted successfully.'));
    }

    /**
     * تعديل بيانات الشعبة الدراسية (مثل تعيين مربي الفصل).
     */
    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);

        $request->validate([
            'section_name' => 'required|string|max:10',
            'capacity' => 'nullable|integer|min:1',
            'class_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $section->update($request->only(['section_name', 'capacity', 'class_teacher_id']));

        return redirect()->back()->with('success', __('Section updated successfully.'));
    }
}
