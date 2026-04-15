<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

/**
 * متحكم إدارة طلبات الإجازة - LeaveRequestController
 * 
 * يتيح للإدارة استعراض طلبات الإجازات المقدمة من المعلمين والموظفين.
 * يمكن من خلاله الموافقة على الطلبات (Approve) أو رفضها (Reject) مع إضافة ملاحظات الإدارة.
 */
class LeaveRequestController extends Controller
{
    /**
     * عرض قائمة طلبات الإجازات.
     * يوفر القدرة على فلترة الطلبات بناءً على حالتها (معلقة، مقبولة، مجسودة، أو مرفوضة).
     */
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['teacher', 'reviewer']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.leave-requests.index', compact('requests'));
    }

    /**
     * قبول (اعتماد) طلب الإجازة إدارياً.
     * يمكن للمدير إضافة ملاحظته كسبب للقبول أو توجيه للقسم المالي على سبيل المثال.
     */
    public function approve(LeaveRequest $leaveRequest, Request $request)
    {
        $leaveRequest->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', __('Approved'));
    }

    /**
     * رفض طلب الإجازة.
     * مع ترك ملاحظة الإدارة لتوضيح سبب الرفض لمقدم الطلب.
     */
    public function reject(LeaveRequest $leaveRequest, Request $request)
    {
        $leaveRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', __('Rejected'));
    }
}
