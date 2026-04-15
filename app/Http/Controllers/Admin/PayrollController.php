<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\PayrollSlip;
use App\Models\Teacher;
use App\Models\Employee;
use App\Models\EmployeeAdvance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * متحكم إدارة مسير الرواتب - PayrollController
 * 
 * هو المحرك الرئيسي لنظام الموارد البشرية.
 * يقوم بتوليد مسير رواتب لجميع المعلمين والموظفين لشهر معين آلياً:
 * 1. يجلب الراتب الأساسي.
 * 2. يخصم السلف المجدولة لهذا الشهر.
 * 3. يحسب صافي الراتب ويولد قسائم الرواتب الفردية (Payroll Slips).
 */
class PayrollController extends Controller
{
    /**
     * عرض قائمة مسيرات الرواتب التي تم إنشاؤها (حسب الشهور).
     */
    public function index()
    {
        $payrolls = Payroll::withCount('slips')->latest()->paginate(20);
        return view('admin.hr.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        return view('admin.hr.payrolls.create');
    }

    /**
     * بدء عملية إعداد واعتماد مسير رواتب لشهر وسنة محددة.
     * يستدعي المنطق الذي يحسب المستحقات لكل موظف ويولد القسائم آلياً.
     * يستخدم Transaction لضمان تماسك البيانات.
     */
    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
            'notes' => 'nullable|string',
        ]);

        // التحقق من عدم تكرار إنشاء المسير لنفس الشهر والسنة
        if (Payroll::where('month', $request->month)->where('year', $request->year)->exists()) {
            return back()->with('error', __('Payroll for this month already exists'));
        }

        try {
            DB::beginTransaction();

            $payroll = Payroll::create([
                'month' => $request->month,
                'year'  => $request->year,
                'notes' => $request->notes,
                'status' => 'draft',
            ]);

            $totalAmount = 0;
            $deductMonth = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT);

            // توليد قسائم رواتب للمعلمين النشطين
            $teachers = Teacher::where('status', 'active')->get();
            foreach ($teachers as $teacher) {
                $advances = EmployeeAdvance::where('advanceable_type', 'App\\Models\\Teacher')
                    ->where('advanceable_id', $teacher->id)
                    ->where('status', 'approved')
                    ->where(function ($q) use ($deductMonth) {
                        $q->where('deduct_month', $deductMonth)->orWhereNull('deduct_month');
                    })->get();

                $advancesTotal = $advances->sum('amount');

                $net = $teacher->salary - $advancesTotal;

                $slip = PayrollSlip::create([
                    'payroll_id'       => $payroll->id,
                    'employee_type'    => 'App\\Models\\Teacher',
                    'employee_id'      => $teacher->id,
                    'basic_salary'     => $teacher->salary,
                    'bonuses'          => 0,
                    'deductions'       => 0,
                    'advances_deducted'=> $advancesTotal,
                    'net_salary'       => max(0, $net),
                ]);

                // تحديث حالة السلفة المخصومة ليتم وسمها كـ 'مخصومة'
                $advances->each(fn($a) => $a->update(['status' => 'deducted']));
                $totalAmount += $slip->net_salary;
            }

            // توليد قسائم رواتب للموظفين الإداريين النشطين
            $employees = Employee::where('status', 'active')->get();
            foreach ($employees as $emp) {
                $advances = EmployeeAdvance::where('advanceable_type', 'App\\Models\\Employee')
                    ->where('advanceable_id', $emp->id)
                    ->where('status', 'approved')
                    ->where(function ($q) use ($deductMonth) {
                        $q->where('deduct_month', $deductMonth)->orWhereNull('deduct_month');
                    })->get();

                $advancesTotal = $advances->sum('amount');
                $net = $emp->salary - $advancesTotal;

                $slip = PayrollSlip::create([
                    'payroll_id'       => $payroll->id,
                    'employee_type'    => 'App\\Models\\Employee',
                    'employee_id'      => $emp->id,
                    'basic_salary'     => $emp->salary,
                    'bonuses'          => 0,
                    'deductions'       => 0,
                    'advances_deducted'=> $advancesTotal,
                    'net_salary'       => max(0, $net),
                ]);

                $advances->each(fn($a) => $a->update(['status' => 'deducted']));
                $totalAmount += $slip->net_salary;
            }

            $payroll->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('admin.hr.payrolls.index')->with('success', __('Payroll generated successfully'));
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', __('Error') . ': ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل المسير بعد توليده، لاستعراض قسائم الأفراد وتعديلها (إضافة مكافآت/خصومات إضافية).
     */
    public function show(Payroll $payroll)
    {
        $payroll->load('slips');
        $slips = $payroll->slips;

        // استخراج الأسماء
        foreach ($slips as $slip) {
            if ($slip->employee_type === 'App\\Models\\Teacher') {
                $slip->staff = Teacher::find($slip->employee_id);
                $slip->staff_type_label = __('Teacher');
            } else {
                $slip->staff = Employee::find($slip->employee_id);
                $slip->staff_type_label = __('Employee');
            }
        }

        return view('admin.hr.payrolls.show', compact('payroll', 'slips'));
    }

    /**
     * اعتماد المسير (يمنع إجراء أي تعديلات مالية إضافية عليه بعد هذه الخطوة).
     */
    public function approve(Payroll $payroll)
    {
        $payroll->update(['status' => 'approved']);
        return back()->with('success', __('Payroll approved'));
    }

    /**
     * وضع علامة "تم الصرف" على المسير (عند تحويل الرواتب فعلياً للبنك أو تسليمها).
     */
    public function markAsPaid(Payroll $payroll)
    {
        $payroll->update(['status' => 'paid']);
        return back()->with('success', __('Payroll marked as paid'));
    }

    /**
     * حذف المسير والتراجع عن العمليات (التراجع عن خصم السلف لتعود كقيد انتظار).
     * مسموح فقط إذا كان المسير لا يزال كمسودة Draft.
     */
    public function destroy(Payroll $payroll)
    {
        if ($payroll->status !== 'draft') {
            return back()->with('error', __('Cannot delete non-draft payroll'));
        }

        // استعادة جميع السلف التي خُصمت في هذا المسير (إرجاعها كـ pending)
        foreach ($payroll->slips as $slip) {
            EmployeeAdvance::where('advanceable_type', $slip->employee_type)
                ->where('advanceable_id', $slip->employee_id)
                ->where('status', 'deducted')
                ->update(['status' => 'pending']);
        }

        $payroll->delete();
        return redirect()->route('admin.hr.payrolls.index')->with('success', __('Payroll deleted'));
    }

    /**
     * توليد ملف PDF لقسيمة راتب (Slip) الفردية لطباعتها للموظف/المعلم.
     */
    public function slipPdf(PayrollSlip $slip)
    {
        $slip->load('payroll');
        if ($slip->employee_type === 'App\\Models\\Teacher') {
            $slip->staff = Teacher::find($slip->employee_id);
        } else {
            $slip->staff = Employee::find($slip->employee_id);
        }

        return view('pdf.payroll_slip', compact('slip'));
    }

    /**
     * عرض شاشة لتعديل قسيمة موظف بشكل فردي (إضافة حوافز أو خصومات يدوية).
     */
    public function editSlip(PayrollSlip $slip)
    {
        $slip->load('payroll');
        if ($slip->employee_type === 'App\\Models\\Teacher') {
            $slip->staff = Teacher::find($slip->employee_id);
        } else {
            $slip->staff = Employee::find($slip->employee_id);
        }
        return view('admin.hr.payrolls.edit_slip', compact('slip'));
    }

    /**
     * حفظ التعديلات اليدوية (المكافآت والخصومات) على قسيمة فردية 
     * وإعادة حساب صافي الراتب والمجموع الكلي للمسير.
     */
    public function updateSlip(Request $request, PayrollSlip $slip)
    {
        $validated = $request->validate([
            'bonuses'    => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        $net = $slip->basic_salary + $validated['bonuses'] - $validated['deductions'] - $slip->advances_deducted;
        $slip->update([
            'bonuses'    => $validated['bonuses'],
            'deductions' => $validated['deductions'],
            'net_salary' => max(0, $net),
            'notes'      => $validated['notes'],
        ]);

        // إعادة حساب إجمالي الراتب
        $payroll = $slip->payroll;
        $payroll->update(['total_amount' => $payroll->slips->sum('net_salary')]);

        return redirect()->route('admin.hr.payrolls.show', $payroll)->with('success', __('Slip updated'));
    }
}
