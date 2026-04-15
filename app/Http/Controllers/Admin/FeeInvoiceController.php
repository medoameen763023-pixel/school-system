<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Student;
use App\Models\Discount;
use App\Http\Requests\StoreFeeInvoiceRequest;
use Illuminate\Http\Request;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class FeeInvoiceController extends Controller
{
    public function index()
    {
        $invoices = FeeInvoice::with(['student', 'feeType', 'receipts'])->latest()->paginate(20);
        return view('admin.fee_invoices.index', compact('invoices'));
    }

    public function create()
    {
        $students = Student::with('schoolClass')->get();
        $feeTypes = FeeType::all();
        $discounts = Discount::where('is_active', true)->get();
        return view('admin.fee_invoices.create', compact('students', 'feeTypes', 'discounts'));
    }

    public function store(StoreFeeInvoiceRequest $request)
    {
        $validated = $request->validated();

        $setting = Setting::first();
        $validated['academic_year'] = $setting ? $setting->academic_year : date('Y') . '/' . (date('Y') + 1);
        $validated['status'] = 'unpaid';

        // حساب الخصم
        if (!empty($validated['discount_id'])) {
            $discount = Discount::find($validated['discount_id']);
            if ($discount) {
                $discountAmount = $discount->type === 'percentage'
                    ? ($validated['amount'] * $discount->value / 100)
                    : $discount->value;
                $validated['discount_amount'] = min($discountAmount, $validated['amount']);
            }
        }

        FeeInvoice::create($validated);

        return redirect()->route('admin.fee-invoices.index')->with('success', 'تم إضافة الفاتورة بنجاح');
    }

    public function edit(FeeInvoice $feeInvoice)
    {
        $students = Student::all();
        $feeTypes = FeeType::all();
        $discounts = Discount::where('is_active', true)->get();
        return view('admin.fee_invoices.edit', compact('feeInvoice', 'students', 'feeTypes', 'discounts'));
    }

    public function update(Request $request, FeeInvoice $feeInvoice)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'amount' => 'required|numeric|min:1',
            'invoice_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $feeInvoice->update($validated);

        return redirect()->route('admin.fee-invoices.index')->with('success', 'تم تحديث الفاتورة بنجاح');
    }

    public function destroy(FeeInvoice $feeInvoice)
    {
        if ($feeInvoice->receipts()->count() > 0) {
            return back()->with('error', 'لا يمكن حذف الفاتورة لوجود سندات قبض مرتبطة بها');
        }
        
        $feeInvoice->delete();
        return redirect()->route('admin.fee-invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }

    public function exportPdf(FeeInvoice $feeInvoice)
    {
        $feeInvoice->load(['student.user', 'student.schoolClass', 'student.section', 'student.parents', 'feeType', 'receipts']);
        
        return view('pdf.fee_invoice', ['invoice' => $feeInvoice]);
    }
}
