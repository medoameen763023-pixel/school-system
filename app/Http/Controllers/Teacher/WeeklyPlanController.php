<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWeeklyPlanRequest;
use App\Models\WeeklyPlan;
use App\Models\SchoolClass;
use App\Models\Subject;

/**
 * متحكم الخطة الأسبوعية - WeeklyPlanController (لوحة المعلم)
 * 
 * يتيح للمعلم إنشاء ورفع الخطط الأسبوعية للمواد التي يدرسها (مسودة ثم تقديم)،
 * ليتم مشاركتها لاحقاً مع إدارة المدرسة و(حسب الإعدادات) مع الطلاب وأولياء الأمور.
 */
class WeeklyPlanController extends Controller
{
    /**
     * عرض قائمة الخطط الأسبوعية المضافة من قبل المعلم.
     */
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $plans = WeeklyPlan::with(['subject', 'schoolClass', 'section'])
            ->where('teacher_id', $teacher->id ?? 0)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('teacher.weekly-plans.index', compact('plans'));
    }

    /**
     * شاشة إضافة خطة أسبوعية جديدة واختيار الصف والمادة.
     */
    public function create()
    {
        $classes = SchoolClass::with('sections')->get();
        $subjects = Subject::all();
        return view('teacher.weekly-plans.create', compact('classes', 'subjects'));
    }

    /**
     * حفظ الخطة الأسبوعية كمسودة (Draft) مبدئياً.
     */
    public function store(StoreWeeklyPlanRequest $request)
    {
        WeeklyPlan::create(array_merge($request->validated(), [
            'teacher_id' => auth()->user()->teacher->id,
            'status' => 'draft',
        ]));

        return redirect()->route('teacher.weekly-plans.index')->with('success', __('Created successfully'));
    }

    /**
     * تقديم (Submit) الخطة الأسبوعية للإدارة للاعتماد بعد التأكد من اكتمالها.
     */
    public function submit(WeeklyPlan $weeklyPlan)
    {
        if ($weeklyPlan->teacher_id != (auth()->user()->teacher->id ?? 0)) {
            abort(403);
        }
        $weeklyPlan->update(['status' => 'submitted']);
        return back()->with('success', __('Submitted'));
    }

    /**
     * حذف خطة أسبوعية خاصة بالمعلم. يتم التأكد من ملكيتها قبل الحذف.
     */
    public function destroy(WeeklyPlan $weeklyPlan)
    {
        if ($weeklyPlan->teacher_id != (auth()->user()->teacher->id ?? 0)) {
            abort(403);
        }
        $weeklyPlan->delete();
        return back()->with('success', __('Deleted successfully'));
    }
}
