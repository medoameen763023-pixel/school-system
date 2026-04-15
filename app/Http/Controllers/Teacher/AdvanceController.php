<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAdvance;
use Illuminate\Http\Request;

/**
 * متحكم سلف المعلمين - AdvanceController (لوحة المعلم)
 * 
 * يتيح للمعلم استعراض طلبات السلف (الرواتب المقدمة) الخاصة به،
 * وتقديم طلبات جديدة للإدارة ليتم مراجعتها والموافقة عليها.
 */
class AdvanceController extends Controller
{
    /**
     * عرض قائمة السلف الخاصة بالمعلم الحالي مع حالاتها (مقبولة، مرفوضة، قيد المراجعة).
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        
        // التحقق من وجود ملف إعداد كمعلم للمستخدم الحالي
        if (!$teacher) {
            return redirect()->back()->with('error', __('Teacher profile not found'));
        }

        $advances = EmployeeAdvance::where('advanceable_type', 'App\Models\Teacher')
            ->where('advanceable_id', $teacher->id)
            ->latest()
            ->paginate(10);

        return view('teacher.advances.index', compact('advances'));
    }

    /**
     * تخزين طلب سلفة جديد في قاعدة البيانات وإرساله للإدارة.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'       => 'required|numeric|min:1',
            'advance_date' => 'required|date',
            'deduct_month' => 'nullable|date_format:Y-m',
            'notes'        => 'nullable|string',
        ]);

        $teacher = auth()->user()->teacher;

        EmployeeAdvance::create([
            'advanceable_type' => 'App\Models\Teacher',
            'advanceable_id'   => $teacher->id,
            'amount'           => $validated['amount'],
            'advance_date'     => $validated['advance_date'],
            'deduct_month'     => $validated['deduct_month'],
            'status'           => 'pending',
            'notes'            => $validated['notes'],
        ]);

        return redirect()->route('teacher.advances.index')->with('success', __('طلب السلفة تم إرساله بنجاح وسيكون قيد المراجعة'));
    }
}
