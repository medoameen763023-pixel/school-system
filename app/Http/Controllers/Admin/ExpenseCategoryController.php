<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * متحكم إدارة التصنيفات المالية للمصروفات - ExpenseCategoryController
 * 
 * يتيح للإدارة تصنيف المصروفات المدرسية 
 * (مثل: صيانة، كهرباء، أنشطة مدرسية، مستلزمات مكتبية).
 */
class ExpenseCategoryController extends Controller
{
    /**
     * عرض قائمة جميع تصنيفات المصروفات المسجلة.
     */
    public function index()
    {
        $categories = \App\Models\ExpenseCategory::all();
        return view('admin.expense_categories.index', compact('categories'));
    }

    /**
     * حفظ تصنيف مصروفات جديد في قاعدة البيانات.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        \App\Models\ExpenseCategory::create($validated);

        return redirect()->route('admin.expense-categories.index')->with('success', __('Category added successfully.'));
    }

    /**
     * تحديث بيانات تصنيف مصروفات محدد.
     */
    public function update(Request $request, string $id)
    {
        $category = \App\Models\ExpenseCategory::findOrFail($id);
        
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('admin.expense-categories.index')->with('success', __('Category updated successfully.'));
    }

    /**
     * حذف التصنيف.
     * يمنع النظام حذف التصنيف إذا كان هناك مصروفات فعلية مسجلة تحته للحفاظ على الأرشيف المالي.
     */
    public function destroy(string $id)
    {
        $category = \App\Models\ExpenseCategory::findOrFail($id);
        
        // التحقق من وجود نفقات مرتبطة قبل الحذف (اختياري ولكنه ممارسة جيدة)
        if ($category->expenses()->count() > 0) {
            return redirect()->route('admin.expense-categories.index')->with('error', __('Cannot delete category. It is associated with one or more expenses.'));
        }

        $category->delete();

        return redirect()->route('admin.expense-categories.index')->with('success', __('Category deleted successfully.'));
    }
}
