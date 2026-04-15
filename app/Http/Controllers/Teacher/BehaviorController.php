<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\StudentBehavior;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * متحكم السلوك الطلابي - BehaviorController (لوحة المعلم)
 * 
 * يتيح للمُعلم تسجيل ومتابعة الملاحظات السلوكية (إيجابية أو سلبية) للطلاب مع إعطاء
 * أو خصم نقاط لكل سلوك. وتنعكس هذه النقاط بحساب وتقييم السلوك النهائي للطالب.
 */
class BehaviorController extends Controller
{
    /**
     * عرض سجل السلوكيات التي قام هذا المعلم بتسجيلها مسبقاً.
     */
    public function index()
    {
        $records = StudentBehavior::with(['student'])
            ->where('teacher_id', auth()->user()->teacher->id ?? 0)
            ->orderBy('date', 'desc')
            ->paginate(20);
        return view('teacher.behavior.index', compact('records'));
    }

    /**
     * عرض شاشة إضافة ملاحظة سلوكية جديدة واختيار الصف والطالب.
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        return view('teacher.behavior.create', compact('classes'));
    }

    /**
     * حفظ السلوك المدوّن من قبل المعلم (النقاط، النوع الإيجابي/السلبي، السبب) للطالب المحدد.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:positive,negative',
            'category' => 'required|string',
            'description' => 'required|string',
            'points' => 'required|integer',
            'date' => 'required|date',
        ]);

        StudentBehavior::create(array_merge($request->all(), [
            'teacher_id' => auth()->user()->teacher->id,
        ]));

        return redirect()->route('teacher.behavior.index')->with('success', __('Created successfully'));
    }
}
