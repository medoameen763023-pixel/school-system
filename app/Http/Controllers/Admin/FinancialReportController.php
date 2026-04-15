<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * متحكم التقرير المالي والإحصائيات المالية - FinancialReportController
 * 
 * يُستخدم لإنشاء وعرض التقارير المالية الخاصة بالمدرسة في فترة زمنية محددة.
 * يحسب إجمالي الإيرادات (المحصلة)، المصروفات، والرواتب، ويستخرج صافي الأرباح/الخسائر.
 */
class FinancialReportController extends Controller
{
    /**
     * عرض التقرير المالي المجمع بناءً على محددات التاريخ (بداية ونهاية).
     * يعرض ملخص الدخل السريع وأحدث العمليات.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // بناء الاستعلامات الأساسية من الجداول المالية
        $receiptsQuery = \App\Models\Receipt::query(); // سندات القبض (الدخل)
        $expensesQuery = \App\Models\Expense::query(); // المصروفات العامة
        $payrollsQuery = \App\Models\Payroll::where('status', 'paid'); // الرواتب المدفوعة

        // تطبيق فلاتر التاريخ في حال توفرها من المستخدم
        if ($startDate && $endDate) {
            $receiptsQuery->whereBetween('receipt_date', [$startDate, $endDate]);
            $expensesQuery->whereBetween('date', [$startDate, $endDate]);
            // بالنسبة للرواتب، نعتمد تاريخ آخر تحديث كونه يمثل شهر الدفع
            $payrollsQuery->whereBetween('updated_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } elseif ($startDate) {
            $receiptsQuery->where('receipt_date', '>=', $startDate);
            $expensesQuery->where('date', '>=', $startDate);
            $payrollsQuery->where('updated_at', '>=', $startDate . ' 00:00:00');
        } elseif ($endDate) {
            $receiptsQuery->where('receipt_date', '<=', $endDate);
            $expensesQuery->where('date', '<=', $endDate);
            $payrollsQuery->where('updated_at', '<=', $endDate . ' 23:59:59');
        }

        // حساب المجاميع
        // إجمالي الدخل: مجموع الإيصالات المقبوضة
        $totalIncome = $receiptsQuery->sum('amount');
        
        // المصروفات العامة: مجموع النفقات المسجلة
        $totalGeneralExpenses = $expensesQuery->sum('amount');

        // تكاليف الموارد البشرية: إجمالي الرواتب المدفوعة
        $totalPayrolls = $payrollsQuery->sum('total_amount') ?? 0;

        // إجمالي التكاليف = المصروفات العامة + الرواتب
        $totalCosts = $totalGeneralExpenses + $totalPayrolls;

        // صافي الربح / الخسارة
        $netProfit = $totalIncome - $totalCosts;

        // جلب أحدث الحركات للعرض في واجهة التقرير
        $recentIncome = $receiptsQuery->with('student.user')->latest('receipt_date')->take(10)->get();
        $recentExpenses = $expensesQuery->with('category')->latest('date')->take(10)->get();

        return view('admin.financial-reports.index', compact(
            'totalIncome',
            'totalGeneralExpenses',
            'totalPayrolls',
            'totalCosts',
            'netProfit',
            'startDate',
            'endDate',
            'recentIncome',
            'recentExpenses'
        ));
    }
}
