<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receipt;
use App\Models\FeeInvoice;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function index()
    {
        $receipts = Receipt::with(['student', 'feeInvoice'])->latest()->paginate(20);
        return view('admin.receipts.index', compact('receipts'));
    }

    public function create(Request $request)
    {
        $students = Student::all();
        // فلترة الفواتير اختيارياً حسب الطالب إذا تم تمريره
        $invoices = collect();
        if ($request->student_id) {
            $invoices = FeeInvoice::with('receipts')->where('student_id', $request->student_id)
                ->whereIn('status', ['unpaid', 'partial'])->get();
        } else {
            $invoices = FeeInvoice::with(['student', 'receipts'])->whereIn('status', ['unpaid', 'partial'])->get();
        }

        return view('admin.receipts.create', compact('students', 'invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_invoice_id' => 'nullable|exists:fee_invoices,id',
            'amount' => 'required|numeric|min:1',
            'receipt_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $setting = Setting::first();
            $validated['academic_year'] = $setting ? $setting->academic_year : date('Y') . '/' . (date('Y') + 1);

            $receipt = Receipt::create($validated);

            // تحديث حالة الفاتورة إذا كانت مرتبطة
            if ($receipt->fee_invoice_id) {
                $invoice = FeeInvoice::find($receipt->fee_invoice_id);
                $totalPaid = currentTotalPaid($invoice); // مساعدة أو منطق محلي
                $totalPaid += $receipt->amount;
                
                if ($totalPaid >= $invoice->amount) {
                    $invoice->status = 'paid';
                } else {
                    $invoice->status = 'partial';
                }
                $invoice->save();
            }

            DB::commit();
            return redirect()->route('admin.receipts.index')->with('success', 'تم إصدار سند القبض بنجاح');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function destroy(Receipt $receipt)
    {
        try {
            DB::beginTransaction();

            $invoice = null;
            if ($receipt->fee_invoice_id) {
                $invoice = FeeInvoice::find($receipt->fee_invoice_id);
            }

            $receipt->delete();

            // إعادة تقييم حالة الفاتورة
            if ($invoice) {
                $totalPaid = Receipt::where('fee_invoice_id', $invoice->id)->sum('amount');
                if ($totalPaid == 0) {
                    $invoice->status = 'unpaid';
                } elseif ($totalPaid >= $invoice->amount) {
                    $invoice->status = 'paid';
                } else {
                    $invoice->status = 'partial';
                }
                $invoice->save();
            }

            DB::commit();
            return redirect()->route('admin.receipts.index')->with('success', 'تم حذف السند بنجاح');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function exportPdf(Receipt $receipt)
    {
        $receipt->load(['student.user', 'student.schoolClass', 'student.section', 'feeInvoice.feeType']);

        return view('pdf.receipt', compact('receipt'));
    }
}

// دالة مساعدة بسيطة للمتحكم أعلاه
function currentTotalPaid($invoice) {
    return \App\Models\Receipt::where('fee_invoice_id', $invoice->id)->sum('amount');
}
