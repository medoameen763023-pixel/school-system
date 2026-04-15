<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * متحكم إدارة المصروفات التشغيلية - ExpenseController
 * 
 * يختص بتسجيل وتتبع المصروفات اليومية والشهرية للمدرسة.
 * يتيح إرفاق فواتير المصروفات (إيصالات الدفع) وتصنيفها وربطها بالمستخدم الذي قام بتسجيلها.
 */
class ExpenseController extends Controller
{
    /**
     * عرض قائمة المصروفات مع تفاصيل التصنيف والمستخدم الذي سجل العملية.
     */
    public function index()
    {
        $expenses = \App\Models\Expense::with(['category', 'recordedBy'])->latest('date')->get();
        return view('admin.expenses.index', compact('expenses'));
    }

    /**
     * عرض شاشة تسجيل مصروف جديد.
     */
    public function create()
    {
        $categories = \App\Models\ExpenseCategory::all();
        return view('admin.expenses.create', compact('categories'));
    }

    /**
     * حفظ المصروف الجديد.
     * يدعم رفع صورة (أو ملف PDF) للإيصال، ويحفظ هوية المستخدم الحالي تلقائياً.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'receipt_attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($request->hasFile('receipt_attachment')) {
            $path = $request->file('receipt_attachment')->store('expenses', 'public');
            $validated['receipt_attachment'] = $path;
        }

        $validated['recorded_by'] = auth()->id();

        \App\Models\Expense::create($validated);

        return redirect()->route('admin.expenses.index')->with('success', __('Expense recorded successfully.'));
    }

    /**
     * عرض شاشة تعديل بيانات مصروف مسجل مسبقاً.
     */
    public function edit(string $id)
    {
        $expense = \App\Models\Expense::findOrFail($id);
        $categories = \App\Models\ExpenseCategory::all();
        return view('admin.expenses.edit', compact('expense', 'categories'));
    }

    /**
     * تحديث بيانات المصروف المحددة.
     * إذا تم رفع إيصال جديد، سيتم حذف الإيصال القديم وتخزين الجديد لتوفير المساحة.
     */
    public function update(Request $request, string $id)
    {
        $expense = \App\Models\Expense::findOrFail($id);

        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'receipt_attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($request->hasFile('receipt_attachment')) {
            // حذف القديم إذا وُجد (اختياري ولكنه ممارسة جيدة)
            if ($expense->receipt_attachment) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($expense->receipt_attachment);
            }
            $path = $request->file('receipt_attachment')->store('expenses', 'public');
            $validated['receipt_attachment'] = $path;
        }

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')->with('success', __('Expense updated successfully.'));
    }

    /**
     * حذف المصروف وحذف المرفق المرتبط به إن وُجد.
     */
    public function destroy(string $id)
    {
        $expense = \App\Models\Expense::findOrFail($id);
        
        if ($expense->receipt_attachment) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($expense->receipt_attachment);
        }

        $expense->delete();

        return redirect()->route('admin.expenses.index')->with('success', __('Expense deleted successfully.'));
    }

    /**
     * طباعة سند المصروف (سند صرف).
     * يعرض السند للطباعة الورقية مع شعار وبيانات المدرسة كإثبات محاسبي.
     */
    public function print(string $id)
    {
        $expense = \App\Models\Expense::with(['category', 'recordedBy'])->findOrFail($id);
        
        $data = [
            'expense' => $expense,
            'schoolName' => \App\Models\Setting::getValue('school_name', app()->getLocale(), 'School Name'),
            'schoolPhone' => \App\Models\Setting::getValue('phone', app()->getLocale(), ''),
            'schoolEmail' => \App\Models\Setting::getValue('email', app()->getLocale(), ''),
            'logo' => \App\Models\Setting::getValue('logo', 'en', null),
        ];

        return view('admin.expenses.print', $data);
    }
}
