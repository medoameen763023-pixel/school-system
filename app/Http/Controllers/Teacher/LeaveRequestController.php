<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

/**
 * متحكم طلبات الإجازات للمعلمين - LeaveRequestController (لوحة المعلم)
 * 
 * يتيح للمعلم تقديم طلبات الإجازة (مرضية، طارئة، اعتيادية) للإدارة، 
 * ومتابعة حالة طلباته السابقة (مقبولة، مرفوضة، قيد المراجعة).
 */
class LeaveRequestController extends Controller
{
    /**
     * استعراض سجل طلبات الإجازة الخاصة بالمعلم الحالي.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $requests = LeaveRequest::where('teacher_id', $teacher->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('teacher.leave-requests.index', compact('requests'));
    }

    /**
     * فتح نموذج تقديم طلب إجازة جديد.
     */
    public function create()
    {
        return view('teacher.leave-requests.create');
    }

    /**
     * تخزين طلب الإجازة المرفوع بالمرفقات (إن وجدت) وإرساله للإدارة.
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:sick,personal,emergency,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $data = $request->except('attachment');
        $data['teacher_id'] = auth()->user()->teacher->id;
        $data['status'] = 'pending';

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('leave-attachments', 'public');
        }

        LeaveRequest::create($data);

        return redirect()->route('teacher.leave-requests.index')->with('success', __('Created successfully'));
    }
}
