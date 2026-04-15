<?php

namespace App\Http\Controllers\ParentPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeeInvoice;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم الرسوم المالية - FeeController (لوحة ولي الأمر)
 * 
 * يسمح لولي الأمر بالاطلاع على الفواتير والرسوم المدرسية المطلوبة لكل ابن،
 * ومعرفة المبالغ المدفوعة، والمتبقية، وتصدير إيصالاتها وفواتيرها كملفات PDF.
 */
class FeeController extends Controller
{
    /**
     * عرض جميع الفواتير والإيصالات المرتبطة بأبناء ولي الأمر الحالي.
     */
    public function index()
    {
        // جلب أرقام (ID) جميع الأبناء المرتبطين بولي الأمر الحالي
        $parentUserId = Auth::id();
        $studentIds = Student::whereHas('parents', function($query) use ($parentUserId) {
            $query->where('users.id', $parentUserId);
        })->pluck('id')->toArray();

        $invoices = FeeInvoice::with(['student.schoolClass', 'feeType', 'discount', 'receipts'])
            ->whereIn('student_id', $studentIds)
            ->latest('invoice_date')
            ->paginate(10);
            
        // حساب إجمالي المبالغ المطلوبة، المدفوعة، والمتبقية
        $totalAmount = FeeInvoice::whereIn('student_id', $studentIds)->sum('amount');
        $totalPaid = \App\Models\Receipt::whereIn('student_id', $studentIds)->sum('amount');
        $totalDue = $totalAmount - $totalPaid;

        return view('parent.fees.index', compact('invoices', 'totalAmount', 'totalPaid', 'totalDue'));
    }

    /**
     * تصدير ومعاينة فاتورة رسوم محددة بصيغة PDF.
     */
    public function exportPdf(FeeInvoice $invoice)
    {
        // التحقق الأمني: التأكد من أن الفاتورة المطلوبة تعود لأحد أبناء ولي الأمر هذا
        $parentUserId = Auth::id();
        $isParent = $invoice->student->parents()->where('users.id', $parentUserId)->exists();
        
        if (!$isParent) {
            abort(403, 'Unauthorized action.');
        }

        return view('pdf.fee_invoice', compact('invoice'));
    }
}
